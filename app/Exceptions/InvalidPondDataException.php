<?php

namespace App\Exceptions;

class InvalidPondDataException extends AquacultureException
{
    /**
     * Pesan bawaan; dapat ditimpa saat exception dibuat: new InvalidPondDataException('pesan khusus').
     *
     * @var string
     */
    protected $message = 'Data kolam tidak valid.';
}
