<?php

namespace App\Http\Controllers;

use App\Domain\Pond\PondFactory;
use App\Models\FishSeed;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FishSeedController extends Controller
{
    public function index(Request $request): View
    {
        $seeds = FishSeed::query()
            ->search($request->string('q')->toString())
            ->jenisAir($request->input('jenis_air'))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('seeds.index', ['seeds' => $seeds]);
    }

    public function create(): View
    {
        return view('seeds.form', ['seed' => new FishSeed(['target_fcr' => 1.2, 'target_survival_rate' => 80])]);
    }

    public function store(Request $request): RedirectResponse
    {
        FishSeed::create($request->validate($this->rules()));

        return redirect()->route('benih.index')->with('success', 'Benih ikan berhasil ditambahkan.');
    }

    public function edit(FishSeed $seed): View
    {
        return view('seeds.form', ['seed' => $seed]);
    }

    public function update(Request $request, FishSeed $seed): RedirectResponse
    {
        $seed->update($request->validate($this->rules()));

        return redirect()->route('benih.index')->with('success', 'Data benih berhasil diperbarui.');
    }

    public function destroy(FishSeed $seed): RedirectResponse
    {
        if ($seed->cultivationCycles()->exists()) {
            return back()->with('error', 'Benih sudah dipakai pada siklus budidaya sehingga tidak dapat dihapus.');
        }

        $seed->delete();

        return redirect()->route('benih.index')->with('success', 'Benih berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'spesies' => ['nullable', 'string', 'max:150'],
            'jenis_air' => ['required', Rule::in(array_keys(PondFactory::jenisOptions()))],
            'supplier' => ['nullable', 'string', 'max:150'],
            'harga_per_ekor' => ['required', 'numeric', 'min:0'],
            'masa_pemeliharaan_hari' => ['required', 'integer', 'min:1', 'max:730'],
            'target_bobot_panen_g' => ['required', 'numeric', 'min:1'],
            'target_survival_rate' => ['required', 'numeric', 'min:1', 'max:100'],
            'target_fcr' => ['required', 'numeric', 'min:0.1', 'max:5'],
        ];
    }
}
