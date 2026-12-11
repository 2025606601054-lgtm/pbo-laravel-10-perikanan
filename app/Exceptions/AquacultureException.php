<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Induk semua error proses bisnis perikanan (Materi 11 - Custom Exception).
 * Pesannya aman ditampilkan langsung kepada pengguna.
 */
abstract class AquacultureException extends RuntimeException
{
}
