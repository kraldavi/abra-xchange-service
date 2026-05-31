<?php

declare(strict_types=1);

use App\Model\StockQuantityCalculator;
use Tester\Assert;
use Tester\TestCase;

require __DIR__ . '/bootstrap.php';

final class StockQuantityCalculatorTest extends TestCase
{
    public function testNegativeRealQuantity(): void
    {
        $subCard = (object) [
            'Quantity' => 0,
            'ReceivedOrderedUnitQuantity' => 5,
            'IssuedOrderedUnitQuantity' => 0,
        ];

        Assert::same(-5, StockQuantityCalculator::getRealQuantity($subCard));
    }

    public function testPositiveRealQuantity(): void
    {
        $subCard = (object) [
            'Quantity' => 10,
            'ReceivedOrderedUnitQuantity' => 2,
            'IssuedOrderedUnitQuantity' => 1,
        ];

        Assert::same(9, StockQuantityCalculator::getRealQuantity($subCard));
    }
}

(new StockQuantityCalculatorTest())->run();
