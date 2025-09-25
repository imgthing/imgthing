<?php

/**
 * @var \Workerman\Worker $worker
 */

use App\Container;
use App\Kernel;
use Workerman\Connection\TcpConnection;
use Workerman\Protocols\Http\Request;

/**
 * @var Kernel $kernel
 */
[, $kernel] = require_once __DIR__ . '/../src/bootstrap.php';

$worker->onMessage = function (TcpConnection $connection, Request $request) use ($kernel) {
    try {
        $response = $kernel->handle($request);

        $connection->send($response);
    } finally {
        $kernel->cleanup();
    }
};
