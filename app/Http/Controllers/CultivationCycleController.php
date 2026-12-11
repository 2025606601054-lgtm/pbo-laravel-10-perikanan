<?php

namespace App\Http\Controllers;

use App\Exceptions\AquacultureException;
use App\Models\CultivationCycle;
use App\Models\FishSeed;
use App\Models\Pond;
use App\Services\CultivationService;
use App\Services\DistributionService;
use App\Services\HarvestEstimator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CultivationCycleController extends Controller
{
    public function __construct(
        private readonly CultivationService $cultivation,
        private readonly DistributionService $distribution,
        private readonly HarvestEstimator $estimator,
    ) {
    }

    public function index(Request $request): View
    {
        $cycles = CultivationCycle::with(['pond', 'fishSeed'])
            ->search($request->string('q')->toString())
            ->status($request->input('status'))
            ->latest('tanggal_tebar')
            ->paginate(10)
            ->withQueryString();

        return view('cycles.index', ['cycles' => $cycles]);
    }

    public function create(): View
    {
        return view('cycles.form', $this->formData(new CultivationCycle([
            'tanggal_tebar' => now(),
            'bobot_awal_g' => 5,
        ])));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        try {
            $cycle = $this->cultivation->tebar($data);
        } catch (AquacultureException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('siklus.show', $cycle)->with('success', 'Penebaran benih berhasil dicatat.');
    }

    public function show(CultivationCycle $cycle): View
    {
        $cycle->load(['pond', 'fishSeed', 'feedingSchedules' => fn ($q) => $q->latest('tanggal')->latest('jam')->limit(10), 'distributions']);

        return view('cycles.show', [
            'cycle' => $cycle,
            'estimate' => $this->estimator->estimate($cycle->snapshot(), $cycle->isAktif() ? null : $cycle->tanggal_panen),
            'stok' => $cycle->isAktif() ? null : $this->distribution->stokTersedia($cycle),
        ]);
    }

    public function edit(CultivationCycle $cycle): View|RedirectResponse
    {
        if (! $cycle->isAktif()) {
            return redirect()->route('siklus.show', $cycle)->with('error', 'Siklus yang sudah dipanen tidak dapat diubah.');
        }

        return view('cycles.form', $this->formData($cycle));
    }

    public function update(Request $request, CultivationCycle $cycle): RedirectResponse
    {
        $data = $request->validate($this->rules());

        try {
            $this->cultivation->perbarui($cycle, $data);
        } catch (AquacultureException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('siklus.show', $cycle)->with('success', 'Siklus budidaya berhasil diperbarui.');
    }

    public function destroy(CultivationCycle $cycle): RedirectResponse
    {
        $cycle->delete();

        return redirect()->route('siklus.index')->with('success', 'Siklus budidaya berhasil dihapus.');
    }

    public function panen(Request $request, CultivationCycle $cycle): RedirectResponse
    {
        $data = $request->validate([
            'tanggal_panen' => ['required', 'date', 'after_or_equal:'.$cycle->tanggal_tebar->toDateString()],
            'hasil_panen_kg' => ['required', 'numeric', 'min:0.01'],
            'harga_jual_per_kg' => ['required', 'numeric', 'min:0'],
        ]);

        try {
            $this->cultivation->panen($cycle, $data);
        } catch (AquacultureException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('siklus.show', $cycle)->with('success', 'Panen berhasil dicatat. Siklus ditutup.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'pond_id' => ['required', Rule::exists('ponds', 'id')],
            'fish_seed_id' => ['required', Rule::exists('fish_seeds', 'id')],
            'tanggal_tebar' => ['required', 'date'],
            'jumlah_tebar' => ['required', 'integer', 'min:1'],
            'bobot_awal_g' => ['required', 'numeric', 'min:0.01'],
            'harga_jual_per_kg' => ['required', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(CultivationCycle $cycle): array
    {
        return [
            'cycle' => $cycle,
            'ponds' => Pond::where('status', Pond::STATUS_AKTIF)->orWhere('id', $cycle->pond_id)->orderBy('kode')->get(),
            'seeds' => FishSeed::orderBy('nama')->get(),
        ];
    }
}
