<?php
namespace App\Xchange\Model;

use stdClass;

final class VendorPrepayModel extends XchangeExtends
{
    /**
     * Returns whether the given product requires prepayment.
     *
     * @param string $internalSku
     * @return bool
     * @throws \Exception
     */
    public function isPrepayRequired(string $internalSku): bool
    {
        $response = $this->callSoap('U_VendorWantsPrepay', [[
            'UserName' => $this->userName,
            'Password' => $this->password,
            'Internal_Sku' => $internalSku,
        ]]);

        $rawResult = $response->U_VendorWantsPrepayResult ?? '';

        return VendorPrepayParser::isPrepayRequired($rawResult);
    }
}
