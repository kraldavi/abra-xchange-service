<?php
namespace App\Model;

use Nette;
use AbraApi;

final class StoreSubCardModel
{
    use Nette\SmartObject;

    /** @var AbraApi\AbraApi */
    private $abraApi;

    public function __construct(AbraApi\AbraApi $abraApi)
    {
        $this->abraApi = $abraApi;
    }

    public function getByStoreCardList(array $storeCardList): array
    {
        return $this->abraApi->get()
            ->class("storesubcards")
            ->select(
                'id',
                'ReceivedOrderedUnitQuantity',
                'storecard_id',
                'ReceivedOrderedQuantity',
                'Quantity',
                'IssuedOrderedUnitQuantity'
            )
            ->where("StoreCard_ID in (?)", $storeCardList)
            ->fetchAll();
    }

    public function getRealQuantity($storeSubCard): int
    {
        return StockQuantityCalculator::getRealQuantity($storeSubCard);
    }
}
