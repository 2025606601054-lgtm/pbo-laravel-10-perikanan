<?php

namespace App\Exceptions;

class KapasitasKolamTerlampauiException extends AquacultureException
{
    /**
     * Pesan bawaan; dapat ditimpa saat exception dibuat: new KapasitasKolamTerlampauiException('pesan khusus').
     *
     * @var string
     */
    protected $message = 'Jumlah tebar melebihi kapasitas kolam.';
}
