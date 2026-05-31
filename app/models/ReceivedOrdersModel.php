<?php
namespace App\Model;

use Nette;
use AbraApi;

/**
 * Received sales order (ABRA).
 */
final class ReceivedOrdersModel
{
    use Nette\SmartObject;

    /** @var AbraApi\AbraApi */
    private $abraApi;

    public function __construct(AbraApi\AbraApi $abraApi)
    {
        $this->abraApi = $abraApi;
    }

    public function getData($id): array
    {
        $tmp = $this->abraApi->get()
            ->class("receivedorders")
            ->select("id", "DisplayName", "DocQueue_ID", "Closed")
            ->expand("rows")
                ->select("ID", "storecard_id", "quantity")
                ->where("storecard_id = ?", $id)
                ->end()
            ->expand("issueddepositinvoices")
                ->class("issueddepositinvoices")
                ->select('id', 'NotPaidAmount')
                ->where("receivedorder_id = :id")
                ->end()
            ->where("confirmed eq true and closed eq false and DocQueue_ID eq '1400000101'")
            ->fetchAll();

        return array_filter($tmp, function ($var) {
            if ($var->rows === []) {
                return false;
            }
            return true;
        });
    }

    public function get($id)
    {
        return $this->abraApi->get()
            ->class("receivedorders")
            ->select("ID", "DisplayName", "DocQueue_ID")
            ->expand("rows")
                ->select("ID", "storecard_id", "quantity")
                ->end()
            ->where("ID eq ?", $id)
            ->fetchAll();
    }

    public function getById(string $id): \stdClass
    {
        return $this->abraApi->get()
            ->class("receivedorders")
            ->select("id")
            ->expand("issueddepositinvoices")
                ->class("issueddepositinvoices")
                ->select('id', 'NotPaidAmount')
                ->where("receivedorder_id = :id")
                ->end()
            ->where("id eq ?", $id)
            ->fetch();
    }

    public function import($receivedOrderId, $selectedRows)
    {
        return $this->abraApi->import()
            ->from("ReceivedOrders", [$receivedOrderId])
            ->into("Issuedorders")
            ->params(["DocQueue_ID" => 'S100000101', "SelectedRows" => $selectedRows])
            ->execute();
    }
}
