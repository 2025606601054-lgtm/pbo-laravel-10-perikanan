<?php

namespace App\Exceptions;

class SiklusTidakAktifException extends AquacultureException
{
    /**
     * Pesan bawaan; dapat ditimpa saat exception dibuat: new SiklusTidakAktifException('pesan khusus').
     *
     * @var string
     */
    protected $message = 'Siklus budidaya tidak dalam status aktif.';
}
