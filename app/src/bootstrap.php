<?php

use App\Container;
use App\Kernel;
use App\Service\LoggerService;
use App\Settings;
use Symfony\Component\Dotenv\Dotenv;

$dotenv = new Dotenv();
$dotenv->load(__DIR__ . '/../.env');

$container = new Container();

try {
    $logger = $container->get(LoggerService::class);
    $kernel = $container->initialize(Kernel::class);
} catch (\Throwable $e) {
    echo $e->getMessage() . "\n";
    exit(1);
}

if (!$container->get(Settings::class)->signature->enabled) {
    $logger->warning('Signature disabled');
}

return [$container, $kernel];
