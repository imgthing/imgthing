<?php

use Workerman\Worker;

$worker = new Worker("http://0.0.0.0:80");
$worker->name = 'app-dev';
$worker->reloadable = true;
$worker->count = 2;

$worker->onWorkerStart = function ($worker) {
    require_once __DIR__ . '/_inline.php';
};

return $worker;
