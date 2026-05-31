<?php
namespace App\Xchange\Model;

use stdClass;

final class FinalizeModel extends XchangeExtends
{

    /**
     * @param string $transactionNumber
     * @return string
     * @throws \Exception
     */
    public function getSerialNumber(string $transactionNumber): string
    {

        $reserveResult = $this->finalize($transactionNumber)->T_FinalizeResult;

        if ($reserveResult->Status !== '0') {
            throw new \Exception('Bad xchange status: ' . $reserveResult->status);
        }

        return $reserveResult->linesOUT->partNumberOUT->SerialNumber;
    }

    /**
     * @param string $transactionNumber
     * @return stdClass
     */
    public function finalize(string $transactionNumber): stdClass
    {
        return $this->getSoapClient()->T_Finalize($this->getMsg($transactionNumber));
    }

    /**
     * @param string $transactionNumber
     * @return array
     */
    private function getMsg(string $transactionNumber): array
    {
        return array(
           "UserName" => $this->userName,
           "Password" => $this->password,
           "CC_TRANSNUM" => $transactionNumber
        );
    }
}
