<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Xchange\Model\PingModel;
use Tester\Assert;
use Tester\TestCase;

$container = require __DIR__ . '/bootstrap.php';

final class PingModelTest extends TestCase
{
    private PingModel $pingModel;

    public function __construct(\Nette\DI\Container $container)
    {
        $this->pingModel = $container->getByType(PingModel::class);
    }

    public function testPingReturnsAliveMessage(): void
    {
        $ping = $this->pingModel->getPingInfo();

        Assert::true($ping['ok']);
        Assert::contains('alive', strtolower($ping['message']));
    }
}

(new PingModelTest($container))->run();
