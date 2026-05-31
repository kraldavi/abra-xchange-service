<?php

declare(strict_types=1);

use App\Xchange\Model\PingResultParser;
use Tester\Assert;
use Tester\TestCase;

require __DIR__ . '/bootstrap.php';

final class PingResultParserTest extends TestCase
{
    public function testParsesStringResponseAsOk(): void
    {
        $result = PingResultParser::parse('0 - We are alive and secure!');

        Assert::true($result['ok']);
        Assert::same('0 - We are alive and secure!', $result['message']);
    }

    public function testParsesStringResponseAsFailed(): void
    {
        $result = PingResultParser::parse('1 - Service unavailable');

        Assert::false($result['ok']);
    }

    public function testParsesObjectResponse(): void
    {
        $result = PingResultParser::parse((object) ['Status' => '0']);

        Assert::true($result['ok']);
        Assert::same('Status: 0', $result['message']);
    }
}

(new PingResultParserTest())->run();
