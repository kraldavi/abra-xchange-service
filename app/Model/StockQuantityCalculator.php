<?php

namespace App\Model;

final class StockQuantityCalculator
{
    public static function getRealQuantity(object $storeSubCard): int
    {
        return $storeSubCard->Quantity
            - $storeSubCard->ReceivedOrderedUnitQuantity
            + $storeSubCard->IssuedOrderedUnitQuantity;
    }
}
