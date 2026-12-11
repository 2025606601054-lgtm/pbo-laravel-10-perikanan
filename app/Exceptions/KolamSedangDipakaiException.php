<?php

namespace App\Exceptions;

class KolamSedangDipakaiException extends AquacultureException
{
    /**
     * Pesan bawaan; dapat ditimpa saat exception dibuat: new KolamSedangDipakaiException('pesan khusus').
     *
     * @var string
     */
    protected $message = 'Kolam sedang dipakai siklus budidaya lain.';
}
