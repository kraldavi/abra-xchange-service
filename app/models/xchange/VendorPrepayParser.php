<?php

namespace App\Xchange\Model;

final class VendorPrepayParser
{
    public static function isPrepayRequired(string $rawResult): bool
    {
        return (int) trim(substr($rawResult, 0, 1)) === 1;
    }
}
