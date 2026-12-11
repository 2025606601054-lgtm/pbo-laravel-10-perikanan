<?php

namespace App\Http\Controllers;

use App\Domain\Pond\PondFactory;
use App\Exceptions\AquacultureException;
use App\Models\Pond;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PondController extends Controller
{
    public function index(Request $request): View
    {
        $ponds = Pond::with('activeCycle.fishSeed')
            ->search($request->string('q')->toString())
            ->jenis($request->input('jenis'))
            ->status($request->input('status'))
            ->orderBy('kode')
            ->paginate(10)
            ->withQueryString();

        return view('ponds.index', ['ponds' => $ponds]);
    }

    public function create(): View
    {
        return view('ponds.form', ['pond' => new Pond(['status' => Pond::STATUS_AKTIF])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['kode'] = strtoupper($data['kode']);

        try {
            $this->validasiDomain($data);
            Pond::create($data);
        } catch (AquacultureException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('kolam.index')->with('success', 'Kolam berhasil ditambahkan.');
    }

    public function show(Pond $pond): View
    {
        $domain = $pond->toDomain();

        return view('ponds.show', [
            'pond' => $pond->load('activeCycle.fishSeed'),
            'domain' => $domain,
            'standar' => $domain->getStandards(),
            'pengukuran' => $pond->waterQualities()->latest('tanggal_ukur')->limit(5)->get(),
            'riwayat' => $pond->cultivationCycles()->with('fishSeed')->latest('tanggal_tebar')->limit(5)->get(),
        ]);
    }

    public function edit(Pond $pond): View
    {
        return view('ponds.form', ['pond' => $pond]);
    }

    public function update(Request $request, Pond $pond): RedirectResponse
    {
        $data = $request->validate($this->rules($pond));
        $data['kode'] = strtoupper($data['kode']);

        try {
            $this->validasiDomain($data);
            $pond->update($data);
        } catch (AquacultureException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('kolam.index')->with('success', 'Data kolam berhasil diperbarui.');
    }

    public function destroy(Pond $pond): RedirectResponse
    {
        if ($pond->cultivationCycles()->exists()) {
            return back()->with('error', 'Kolam memiliki riwayat siklus budidaya sehingga tidak dapat dihapus.');
        }

        $pond->delete();

        return redirect()->route('kolam.index')->with('success', 'Kolam berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(?Pond $pond = null): array
    {
        return [
            'kode' => ['required', 'string', 'max:20', Rule::unique('ponds', 'kode')->ignore($pond?->id)],
            'nama' => ['required', 'string', 'max:100'],
            'jenis' => ['required', Rule::in(array_keys(PondFactory::jenisOptions()))],
            'luas_m2' => ['required', 'numeric', 'min:1', 'max:1000000'],
            'kedalaman_m' => ['required', 'numeric', 'min:0.1', 'max:20'],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'status' => ['required', Rule::in(array_keys(Pond::statusOptions()))],
        ];
    }

    /**
     * Membangun objek domain sebagai lapisan validasi bisnis tambahan.
     *
     * @param  array<string, mixed>  $data
     */
    private function validasiDomain(array $data): void
    {
        PondFactory::make($data['jenis'], $data['kode'], $data['nama'], (float) $data['luas_m2'], (float) $data['kedalaman_m']);
    }
}
