<?php
namespace App\Xchange\Model;

use stdClass;

final class ReserveModel extends XchangeExtends
{
    private array $cc;

    public function __construct(array $xchangeConnection, array $cc)
    {
        parent::__construct($xchangeConnection);
        $this->cc = $cc;
    }

    /**
     * @param string $internalSku
     * @param string $status
     * @param string $poNumber
     * @return string
     * @throws \Exception
     */
    public function getTransactionNumber(
        string $internalSku,
        string $status = '',
        string $poNumber = '',
        bool $isPrepayRequired = false
    ): string {
        $reserveResult = '';

        if ($isPrepayRequired) {
            $reserveResult = $this->reserveWithCC($internalSku, $status, $poNumber)->T_ReserveResult;
        } else {
            $reserveResult = $this->reserve($internalSku, $status, $poNumber)->T_ReserveResult;
        }

        if ($reserveResult->Status !== '0') {
            throw new \Exception('Bad xchange status: ' . $reserveResult->status);
        }

        return $reserveResult->Transaction_Number;
    }

    /**
     * @param string $internalSku
     * @param string $status
     * @param string $poNumber
     * @return stdClass
     */
    public function reserve(string $internalSku, string $status = '', string $poNumber = ''): stdClass
    {
        return $this->getSoapClient()->T_Reserve($this->getMsg($internalSku, $status, $poNumber));
    }

    /**
     * @param string $internalSku
     * @param string $status
     * @param string $poNumber
     * @return stdClass
     */
    public function reserveWithCC(string $internalSku, string $status = '', string $poNumber = ''): stdClass
    {
        return $this->getSoapClient()->T_Reserve(
            $this->getMsg(
                $internalSku,
                $status,
                $poNumber,
                $this->cc['ccName'],
                $this->cc['ccExpiry'],
                $this->cc['ccNumber'],
                $this->cc['ccEmail'],
                $this->cc['ccType']
            )
        );
    }

    /**
     * @param string $internalSku
     * @param string $status
     * @param string $poNumber
     * @param string $ccName
     * @param string $ccExpiry
     * @param string $ccNumber
     * @param string $ccEmail
     * @param string $ccType
     * @return array[]
     */
    private function getMsg(
        string $internalSku,
        string $status = '',
        string $poNumber = '',
        string $ccName = '',
        string $ccExpiry = '',
        string $ccNumber = '',
        string $ccEmail = '',
        string $ccType = ''
    ): array {
        return [
            'po' => [
                'UserName' => $this->userName,
                'Password' => $this->password,
                'Status' => $status,
                'POnumber' => $poNumber,
                'CC_NAME' => $ccName,
                'CC_EXPIRY' => $ccExpiry,
                'CC_CARDNUMBER' => $ccNumber,
                'CC_EMAIL' => $ccEmail,
                'CC_TYPE' => $ccType,
                'feature1' => '',
                'feature2' => '',
                'linesIN' => [$this->getLinesIN($internalSku)],
            ],
        ];
    }

    /**
     * @param string $internalSku
     * @return string[]
     */
    private function getLinesIN(string $internalSku): array
    {
        return [
            'InternalSku' => $internalSku,
            'HardwareNumber' => '',
            'opt1' => '',
            'opt2' => '',
        ];
    }
}
