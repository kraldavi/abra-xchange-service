<?php
namespace App\Model;

use DateTime;
use DateTimeZone;
use Nette;
use AbraApi;

final class StoreBatchModel
{
    use Nette\SmartObject;

    /** @var AbraApi\AbraApi */
    private $abraApi;

    public function __construct(AbraApi\AbraApi $abraApi)
    {
        $this->abraApi = $abraApi;
    }

    public function insert(string $storeCardId, string $serialNumber): AbraApi\Results\Interfaces\IInsertResult
    {
        $date = new DateTime('now', new DateTimeZone('UTC'));

        $tmpStoreBatches = [
            'expirationdate$date' => '2026-06-15T22:00:00.000Z',
            "hidden" => false,
            "name" => $serialNumber,
            "note" => "",
            'productiondate$date' => $date->format('Y-m-d\TH:i:s.v\Z'),
            "serialnumber" => true,
            "specification" => "Xchange",
            "storecard_id" => $storeCardId,
        ];

        return $this->abraApi->insert()
            ->class("storebatches")
            ->data($tmpStoreBatches)
            ->execute();
    }
}
