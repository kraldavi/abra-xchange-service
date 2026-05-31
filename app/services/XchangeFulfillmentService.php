<?php

namespace App\Service;

use App\Model\IssuedOrderModel;
use App\Model\ReceiptCardModel;
use App\Model\ReceivedOrderPolicy;
use App\Model\ReceivedOrdersModel;
use App\Model\StoreBatchModel;
use App\Model\StoreCardModel;
use App\Model\StoreSubCardModel;
use App\Model\SuppliersModel;
use App\Xchange\Model\FinalizeModel;
use App\Xchange\Model\ReserveModel;
use App\Xchange\Model\VendorPrepayModel;
use Tracy\Debugger;

/**
 * Orchestrates workflow: negative stock → issued order → license purchase → receipt.
 */
class XchangeFulfillmentService
{
    private IssuedOrderModel $issuedOrderModel;
    private ReceiptCardModel $receiptCardModel;
    private StoreBatchModel $storeBatchModel;
    private StoreSubCardModel $storeSubCardModel;
    private StoreCardModel $storeCardModel;
    private ReserveModel $reserveModel;
    private FinalizeModel $finalizeModel;
    private ReceivedOrdersModel $receivedOrdersModel;
    private SuppliersModel $suppliersModel;
    private VendorPrepayModel $vendorPrepayModel;

    public function __construct(
        IssuedOrderModel $issuedOrderModel,
        ReceiptCardModel $receiptCardModel,
        StoreBatchModel $storeBatchModel,
        StoreSubCardModel $storeSubCardModel,
        StoreCardModel $storeCardModel,
        ReserveModel $reserveModel,
        FinalizeModel $finalizeModel,
        ReceivedOrdersModel $receivedOrdersModel,
        SuppliersModel $suppliersModel,
        VendorPrepayModel $vendorPrepayModel
    ) {
        $this->issuedOrderModel = $issuedOrderModel;
        $this->receiptCardModel = $receiptCardModel;
        $this->storeBatchModel = $storeBatchModel;
        $this->storeSubCardModel = $storeSubCardModel;
        $this->storeCardModel = $storeCardModel;
        $this->reserveModel = $reserveModel;
        $this->finalizeModel = $finalizeModel;
        $this->receivedOrdersModel = $receivedOrdersModel;
        $this->suppliersModel = $suppliersModel;
        $this->vendorPrepayModel = $vendorPrepayModel;
    }

    public function run(): void
    {
        $storeCardList = $this->storeCardModel->getXChangeIdList();
        $storeSubCardList = $this->storeSubCardModel->getByStoreCardList($storeCardList);

        foreach ($storeSubCardList as $storeSubCard) {
            $this->processStoreSubCard($storeSubCard);
        }
    }

    private function processStoreSubCard(object $storeSubCard): void
    {
        $storeCardId = $storeSubCard->storecard_id;

        Debugger::log("Checking store sub card ID: {$storeCardId}", 'info');

        if ($this->storeSubCardModel->getRealQuantity($storeSubCard) >= 0) {
            return;
        }

        Debugger::log("Negative quantity detected for store sub card ID: {$storeCardId}", 'warning');

        $storeCard = $this->storeCardModel->getDataForXChangeById($storeCardId);
        if ($storeCard->x_xchange_sku === '') {
            return;
        }

        $receivedOrders = $this->receivedOrdersModel->getData($storeCardId);
        if ($receivedOrders === []) {
            return;
        }

        Debugger::log("Processing received orders for store sub card ID: {$storeCardId}", 'info');

        foreach ($receivedOrders as $receivedOrder) {
            $this->processReceivedOrder($storeSubCard, $storeCard, $receivedOrder);
        }
    }

    private function processReceivedOrder(object $storeSubCard, object $storeCard, object $receivedOrder): void
    {
        if (!ReceivedOrderPolicy::isEligibleForProcessing($receivedOrder)) {
            Debugger::log("Unpaid or closed received order: {$receivedOrder->id}", 'info');
            return;
        }

        Debugger::log("Valid received order found: {$receivedOrder->id}", 'info');

        $supplierFirmId = $this->suppliersModel->getFirmId($storeCard->MainSupplier_ID);
        $issuedOrderResult = $this->issuedOrderModel->insert($storeSubCard->storecard_id, $supplierFirmId);
        $issuedOrder = $this->issuedOrderModel->getById($issuedOrderResult->getInsertedId());

        [$storeBatchList, $serialNumbers] = $this->purchaseLicenses($storeSubCard, $storeCard, $issuedOrder);
        Debugger::log('Generated serial numbers: ' . implode(',', $serialNumbers), 'info');

        $receiptResult = $this->issuedOrderModel->import($issuedOrderResult->getInsertedId());
        $receipt = $this->receiptCardModel->getById($receiptResult->getId());

        $this->receiptCardModel->update(
            $receiptResult->getId(),
            $storeBatchList,
            $receipt->rows[0]->id,
            $issuedOrder->DisplayName
        );

        Debugger::log("Updated receipt card ID: {$receiptResult->getId()}", 'info');
    }

    /**
     * @return array{0: list<mixed>, 1: list<string>}
     */
    private function purchaseLicenses(object $storeSubCard, object $storeCard, object $issuedOrder): array
    {
        $storeBatchList = [];
        $serialNumbers = [];
        $isPrepayRequired = $this->vendorPrepayModel->isPrepayRequired($storeCard->x_xchange_sku);

        foreach ($issuedOrder->rows as $row) {
            for ($i = 0; $i < $row->quantity; $i++) {
                $transactionNumber = $this->reserveModel->getTransactionNumber(
                    $storeCard->x_xchange_sku,
                    '',
                    $issuedOrder->DisplayName,
                    $isPrepayRequired
                );
                $serialNumber = $this->finalizeModel->getSerialNumber($transactionNumber);
                $serialNumbers[] = $serialNumber;
                $storeBatchList[] = $this->storeBatchModel->insert($storeSubCard->storecard_id, $serialNumber);
            }
        }

        return [$storeBatchList, $serialNumbers];
    }
}
