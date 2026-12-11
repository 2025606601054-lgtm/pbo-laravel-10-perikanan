<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Tiga halaman yang menyalin isi file Excel tugas besar (dapat diakses tanpa login).
 */
class TugasBesarController extends Controller
{
    /** Halaman 1: Daftar 37 Website -> baris No. 10 (Gustave Dewangga). */
    public function profil(): View
    {
        return view('tugas.profil', ['data' => config('tugas_besar.profil')]);
    }

    /** Halaman 2: Pemetaan 14 Materi. */
    public function pemetaan(): View
    {
        return view('tugas.pemetaan', ['data' => config('tugas_besar.pemetaan')]);
    }

    /** Halaman 3: Penilaian & Ringkasan. */
    public function penilaian(): View
    {
        return view('tugas.penilaian', ['data' => config('tugas_besar.penilaian')]);
    }
}
