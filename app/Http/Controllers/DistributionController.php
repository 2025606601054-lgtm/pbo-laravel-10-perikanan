<?php

namespace App\Http\Controllers;

use App\Exceptions\AquacultureException;
use App\Models\CultivationCycle;
use App\Models\Distribution;
use App\Services\DistributionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DistributionController extends Controller
{
    public function __construct(private readonly DistributionService $service)
    {
    }

    public function index(Request $request): View
    {
        $distributions = Distribution::with('cultivationCycle.pond')
            ->search($request->string('q')->toString())
            ->status($request->input('status'))
            ->latest('tanggal_kirim')
            ->paginate(10)
            ->withQueryString();

        return view('distributions.index', ['distributions' => $distributions]);
    }

    public function create(Request $request): View
    {
        return view('distributions.form', $this->formData(new Distribution([
            'cultivation_cycle_id' => $request->input('siklus'),
            'tanggal_kirim' => now(),
            'status' => Distribution::STATUS_DIJADWALKAN,
        ])));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        try {
            $this->service->catat($data);
        } catch (AquacultureException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('distribusi.index')->with('success', 'Distribusi berhasil dicatat.');
    }

    public function edit(Distribution $distribution): View
    {
        return view('distributions.form', $this->formData($distribution));
    }

    public function update(Request $request, Distribution $distribution): RedirectResponse
    {
        $data = $request->validate($this->rules());

        try {
            $this->service->catat($data, $distribution);
        } catch (AquacultureException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('distribusi.index')->with('success', 'Distribusi berhasil diperbarui.');
    }

    public function destroy(Distribution $distribution): RedirectResponse
    {
        $distribution->delete();

        return redirect()->route('distribusi.index')->with('success', 'Distribusi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'cultivation_cycle_id' => ['required', Rule::exists('cultivation_cycles', 'id')],
            'tujuan' => ['required', 'string', 'max:150'],
            'kota' => ['nullable', 'string', 'max:100'],
            'tanggal_kirim' => ['required', 'date'],
            'jumlah_kg' => ['required', 'numeric', 'min:0.01'],
            'harga_per_kg' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(array_keys(Distribution::statusOptions()))],
            'catatan' => ['nullable', 'string', 'max:300'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(Distribution $distribution): array
    {
        $cycles = CultivationCycle::with('pond')
            ->where('status', CultivationCycle::STATUS_PANEN)
            ->orderByDesc('tanggal_panen')
            ->get();

        return [
            'distribution' => $distribution,
            'cycles' => $cycles,
            'stok' => $cycles->mapWithKeys(fn (CultivationCycle $c) => [
                $c->id => $this->service->stokTersedia($c, $distribution->exists ? $distribution : null),
            ]),
        ];
    }
}
