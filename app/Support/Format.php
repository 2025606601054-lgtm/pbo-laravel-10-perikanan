<?php

namespace App\Support;

use App\Traits\FormatsIndonesian;

/**
 * Helper statis untuk Blade, mis. Format::rupiah($nilai) (Materi 10 - Static, Final, Trait).
 */
final class Format
{
    use FormatsIndonesian;

    private function __construct()
    {
        // Kelas utilitas: tidak untuk diinstansiasi.
    }
}
