<?php

declare(strict_types=1);

use App\Xchange\Model\XchangeException;
use Tester\Assert;
use Tester\TestCase;

require __DIR__ . '/bootstrap.php';

final class XchangeExceptionTest extends TestCase
{
    public function testConnectionFailedDescribesHttp404(): void
    {
        $exception = XchangeException::connectionFailed(
            'https://example.test/service.asmx?WSDL',
            new RuntimeException('HTTP request failed! HTTP/1.1 404 Not Found')
        );

        Assert::contains('404', $exception->getMessage());
        Assert::contains('WSDL', $exception->getMessage());
    }

    public function testSoapCallFailedIncludesOperationName(): void
    {
        $exception = XchangeException::soapCallFailed(
            'U_Ping',
            new SoapFault('Server', 'Timeout')
        );

        Assert::contains('U_Ping', $exception->getMessage());
    }
}

(new XchangeExceptionTest())->run();
