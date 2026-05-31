<?php
namespace App\Model;

use Nette;
use AbraApi;

/**
 * Goods receipt (ABRA).
 */
final class ReceiptCardModel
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
            ->class("receiptcards")
            ->select('id', 'Description')
            ->expand("rows")
            ->end()
            ->where("id eq ?", $id)
            ->fetch();
    }

    public function update(string $id, array $storeBatchList, string $idRows, string $issuedOrderDisplayName = '')
    {
        $docRowBatches = [];
        foreach ($storeBatchList as $storeBatch) {
            $docRowBatches[] = ["StoreBatch_ID" => $storeBatch->getInsertedId()];
        }

        return $this->abraApi->update()
            ->class("receiptcards")
            ->data([
                'Description' => 'xChange ' . $issuedOrderDisplayName,
                "rows" => [
                    [
                        "id" => $idRows,
                        "BatchStatus" => 0,
                        "DocRowBatches" => $docRowBatches,
                    ],
                ],
            ])
            ->whereId($id)
            ->execute();
    }

    public function insert(
        string $storeCardId,
        string $firmId,
        array $storeBatchList,
        int $quantity = 1
    ): AbraApi\Results\Interfaces\IInsertResult {
        $docRowBatches = [];
        foreach ($storeBatchList as $storeBatch) {
            $docRowBatches[] = ["StoreBatch_ID" => $storeBatch->getInsertedId()];
        }

        $tmpReceiptCards = [
            "actualizesuppliers" => true,
            'DocDate$DATE' => date('Y-m-d\TH:i:u'),
            "docqueue_id" => "L000000101",
        ];

        return $this->abraApi->insert()
            ->class("receiptcards")
            ->data($tmpReceiptCards)
            ->execute();
    }
}
