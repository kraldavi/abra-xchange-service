<?php

require __DIR__ . '/../vendor/autoload.php';

$configurator = new Nette\Configurator();
$configurator->enableTracy(__DIR__ . '/../log/log_tester');
$configurator->setTimeZone('Europe/Prague');
$configurator->setTempDirectory(__DIR__ . '/../log/temp_tester');
$configurator->createRobotLoader()
    ->addDirectory(__DIR__ . '/../app')
    ->register();

$configurator->addConfig(__DIR__ . '/../app/config/config.neon');

$configLocal = __DIR__ . '/../app/config/config.local.neon';
if (is_file($configLocal)) {
    $configurator->addConfig($configLocal);
}

Tester\Environment::setup();
date_default_timezone_set('Europe/Prague');

return $configurator->createContainer();
