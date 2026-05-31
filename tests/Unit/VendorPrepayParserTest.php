<?php

declare(strict_types=1);

use App\Xchange\Model\VendorPrepayParser;
use Tester\Assert;
use Tester\TestCase;

require __DIR__ . '/bootstrap.php';

final class VendorPrepayParserTest extends TestCase
{
    public function testPrepayRequiredWhenResponseStartsWithOne(): void
    {
        Assert::true(VendorPrepayParser::isPrepayRequired('1'));
        Assert::true(VendorPrepayParser::isPrepayRequired('1 - prepay required'));
    }

    public function testPrepayNotRequiredWhenResponseStartsWithZero(): void
    {
        Assert::false(VendorPrepayParser::isPrepayRequired('0'));
        Assert::false(VendorPrepayParser::isPrepayRequired('0 - ok'));
    }
}

(new VendorPrepayParserTest())->run();
