<?php

require __DIR__ . '/../bootstrap.php';

if (!getenv('INTEGRATION_TESTS')) {
    Tester\Environment::skip('Integration tests disabled. Run: INTEGRATION_TESTS=1 composer test:integration');
}
