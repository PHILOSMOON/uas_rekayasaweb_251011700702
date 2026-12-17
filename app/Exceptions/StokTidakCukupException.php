<?php

namespace App\Exceptions;

use RuntimeException;

/** Dilempar saat pesanan tidak dapat dibuat karena stok/produk bermasalah. */
class StokTidakCukupException extends RuntimeException
{
}
