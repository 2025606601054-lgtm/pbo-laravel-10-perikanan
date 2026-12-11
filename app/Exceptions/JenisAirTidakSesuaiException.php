<?php

namespace App\Exceptions;

class JenisAirTidakSesuaiException extends AquacultureException
{
    /**
     * Pesan bawaan; dapat ditimpa saat exception dibuat: new JenisAirTidakSesuaiException('pesan khusus').
     *
     * @var string
     */
    protected $message = 'Jenis air benih tidak sesuai dengan jenis kolam.';
}
