<?php
namespace App\Model;

use Nette;
use AbraApi;

final class StoreCardModel
{
    use Nette\SmartObject;

    /** @var AbraApi\AbraApi */
    private $abraApi;

    public function __construct(AbraApi\AbraApi $abraApi)
    {
        $this->abraApi = $abraApi;
    }

    public function getDataForXChangeById(string $id): \stdClass
    {
        return $this->abraApi->get()
            ->class("storecards")
            ->select(
                'id',
                'code',
                'name',
                'Producer_ID',
                'MainSupplier_ID',
                'x_xchange_nakup',
                'x_xchange_sku',
                'MainUnitRate'
            )
            ->where("id eq ?", $id)
            ->fetch();
    }

    public function getById(string $id): \stdClass
    {
        return $this->abraApi->get()
            ->class("storecards")
            ->where("id eq ?", $id)
            ->fetch();
    }

    public function getXChangeIdList(): array
    {
        return $this->abraApi->get()
            ->class("storecards")
            ->select('id')
            ->where("x_xchange_nakup eq true")
            ->fetchFlat('id');
    }
}
