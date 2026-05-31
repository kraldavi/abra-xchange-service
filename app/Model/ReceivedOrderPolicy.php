<?php

namespace App\Model;

final class ReceivedOrderPolicy
{
    public static function isEligibleForProcessing(object $receivedOrder): bool
    {
        return $receivedOrder->issueddepositinvoices !== []
            && $receivedOrder->issueddepositinvoices[0]->NotPaidAmount === 0
            && $receivedOrder->Closed === false;
    }
}
