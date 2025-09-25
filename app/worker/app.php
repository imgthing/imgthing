<?php

use App\Container;
use App\Kernel;
use App\Service\CacheService;
use App\Settings;
use Workerman\Connection\TcpConnection;
use Workerman\Protocols\Http\Request;
use Workerman\Timer;
use Workerman\Worker;

require_once __DIR__ . '/../vendor/autoload.php';

/**
 * @var Container $container
 * @var Kernel $kernel
 */
[$container, $kernel] = require_once __DIR__ . '/../src/bootstrap.php';

/** @noinspection PhpObjectFieldsAreOnlyWrittenInspection */
$app = new Worker('http://0.0.0.0:80');
$app->name = 'app';
$app->count = $container->get(Settings::class)->workers;

$app->onMessage = function (TcpConnection $connection, Request $request) use ($kernel) {
    try {
        $response = $kernel->handle($request);

        $connection->send($response);
    } finally {
        $kernel->cleanup();
    }
};

/** @noinspection PhpObjectFieldsAreOnlyWrittenInspection */
$cleaner = new Worker();
$cleaner->name = 'cleaner';
$cleaner->count = 1;

$cleaner->onWorkerStart = function () use ($container) {
    $cacheService = $container->get(CacheService::class);

    Timer::add(60, function () use ($cacheService) {
        $cacheService->cleanUp();
    });
};

Worker::runAll();
