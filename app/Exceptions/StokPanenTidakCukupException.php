<?php

namespace App\Exceptions;

class StokPanenTidakCukupException extends AquacultureException
{
    /**
     * Pesan bawaan; dapat ditimpa saat exception dibuat: new StokPanenTidakCukupException('pesan khusus').
     *
     * @var string
     */
    protected $message = 'Stok hasil panen tidak mencukupi untuk distribusi ini.';
}
