<?php

declare(strict_types=1);

use App\Model\ReceivedOrderPolicy;
use Tester\Assert;
use Tester\TestCase;

require __DIR__ . '/bootstrap.php';

final class ReceivedOrderPolicyTest extends TestCase
{
    public function testEligibleWhenPaidAndOpen(): void
    {
        $order = (object) [
            'Closed' => false,
            'issueddepositinvoices' => [
                (object) ['NotPaidAmount' => 0],
            ],
        ];

        Assert::true(ReceivedOrderPolicy::isEligibleForProcessing($order));
    }

    public function testNotEligibleWhenUnpaid(): void
    {
        $order = (object) [
            'Closed' => false,
            'issueddepositinvoices' => [
                (object) ['NotPaidAmount' => 100],
            ],
        ];

        Assert::false(ReceivedOrderPolicy::isEligibleForProcessing($order));
    }

    public function testNotEligibleWhenClosed(): void
    {
        $order = (object) [
            'Closed' => true,
            'issueddepositinvoices' => [
                (object) ['NotPaidAmount' => 0],
            ],
        ];

        Assert::false(ReceivedOrderPolicy::isEligibleForProcessing($order));
    }

    public function testNotEligibleWithoutDepositInvoices(): void
    {
        $order = (object) [
            'Closed' => false,
            'issueddepositinvoices' => [],
        ];

        Assert::false(ReceivedOrderPolicy::isEligibleForProcessing($order));
    }
}

(new ReceivedOrderPolicyTest())->run();
