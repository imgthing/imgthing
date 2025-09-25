<?php

use Workerman\Worker;

require_once __DIR__ . '/../vendor/autoload.php';

require_once __DIR__ . '/worker.php';
require_once __DIR__ . '/watcher.php';

Worker::runAll();
