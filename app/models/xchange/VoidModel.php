<?php
namespace App\Xchange\Model;

use Nette;
use stdClass;

final class VoidModel extends XchangeExtends
{
    public function void(string $transactionNumber): stdClass
    {
        return $this->getSoapClient()->T_Void($this->getMsg($transactionNumber));
    }

    /**
     * @return array<string, string>
     */
    private function getMsg(string $transactionNumber): array
    {
        return [
            'UserName' => $this->userName,
            'Password' => $this->password,
            'CC_TRANSNUM' => $transactionNumber,
        ];
    }
}
