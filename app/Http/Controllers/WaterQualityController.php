<?php

namespace App\Http\Controllers;

use App\Models\Pond;
use App\Models\WaterQuality;
use App\Services\WaterQualityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WaterQualityController extends Controller
{
    public function __construct(private readonly WaterQualityService $service)
    {
    }

    public function index(Request $request): View
    {
        $readings = WaterQuality::with(['pond', 'user'])
            ->untukKolam($request->input('pond_id'))
            ->status($request->input('status'))
            ->latest('tanggal_ukur')
            ->paginate(10)
            ->withQueryString();

        return view('water.index', [
            'readings' => $readings,
            'ponds' => Pond::orderBy('kode')->get(),
        ]);
    }

    public function create(): View
    {
        return view('water.form', [
            'reading' => new WaterQuality(['tanggal_ukur' => now()]),
            'ponds' => Pond::orderBy('kode')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;

        $reading = $this->service->simpan($data);

        return redirect()->route('kualitas-air.index')
            ->with('success', 'Pengukuran tersimpan. Status kualitas air: '.ucfirst($reading->status).'.');
    }

    public function edit(WaterQuality $reading): View
    {
        return view('water.form', [
            'reading' => $reading,
            'ponds' => Pond::orderBy('kode')->get(),
        ]);
    }

    public function update(Request $request, WaterQuality $reading): RedirectResponse
    {
        $this->service->simpan($this->validated($request), $reading);

        return redirect()->route('kualitas-air.index')->with('success', 'Data kualitas air berhasil diperbarui.');
    }

    public function destroy(WaterQuality $reading): RedirectResponse
    {
        $reading->delete();

        return redirect()->route('kualitas-air.index')->with('success', 'Data kualitas air berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'pond_id' => ['required', Rule::exists('ponds', 'id')],
            'tanggal_ukur' => ['required', 'date'],
            'ph' => ['required', 'numeric', 'between:0,14'],
            'suhu' => ['required', 'numeric', 'between:0,50'],
            'oksigen_terlarut' => ['required', 'numeric', 'between:0,20'],
            'amonia' => ['required', 'numeric', 'between:0,10'],
            'salinitas' => ['nullable', 'numeric', 'between:0,60'],
        ]);

        $pond = Pond::findOrFail($data['pond_id']);

        if ($pond->jenis === 'air_payau' && ($data['salinitas'] ?? null) === null) {
            throw ValidationException::withMessages(['salinitas' => 'Salinitas wajib diisi untuk kolam air payau.']);
        }

        return $data;
    }
}
