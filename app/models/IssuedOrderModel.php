<?php
namespace App\Model;

use Nette;
use AbraApi;

/**
 * Issued purchase order (ABRA).
 */
final class IssuedOrderModel
{
    use Nette\SmartObject;

    /** @var AbraApi\AbraApi */
    private $abraApi;

    public function __construct(AbraApi\AbraApi $abraApi)
    {
        $this->abraApi = $abraApi;
    }

    public function getById(string $id): \stdClass
    {
        return $this->abraApi->get()
            ->class("issuedorders")
            ->select('id', 'DisplayName')
            ->expand("rows")
                ->select("ID", "storecard_id", "quantity")
                ->end()
            ->where("id eq ?", $id)
            ->fetch();
    }

    public function insert(string $storeCardId, string $firmId = null, int $quantity = 1)
    {
        $tmpIssuedOrders = [
            "Firm_ID" => $firmId,
            "WithPrices" => true,
            "Rows" => [
                [
                    "rowtype" => 3,
                    "division_id" => "1000000101",
                    "busorder_id" => 1300000101,
                    "BusTransaction_ID" => "1D00000101",
                    "store_id" => "4100000101",
                    "storecard_id" => $storeCardId,
                    "quantity" => $quantity,
                    "qunit" => "ks",
                ],
            ],
        ];

        return $this->abraApi->insert()
            ->class("issuedorders")
            ->data($tmpIssuedOrders)
            ->execute();
    }

    public function importReceiptCard($issuedOrdersId, $receiptCardsId)
    {
        $this->abraApi->import()
            ->from("CDMK5QAWZZDL342X01C0CX3FCC", [$issuedOrdersId])
            ->into("E03ZNUMDTCC4PDAUIEY1MBTJC0", $receiptCardsId)
            ->params(["DocQueue_ID" => 'L000000101'])
            ->execute();
    }

    public function import(
        $issuedOrdersId,
        string $storeCardId = '',
        string $firmId = '',
        array $storeBatchList = [],
        int $quantity = 1
    ) {
        $tmpReceiptCards = [
            "docqueue_id" => "L000000101",
        ];

        return $this->abraApi->import()
            ->from("IssuedOrders", [$issuedOrdersId])
            ->into("ReceiptCards")
            ->params($tmpReceiptCards)
            ->execute();
    }
}
