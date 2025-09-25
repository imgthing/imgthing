<?php

use \Workerman\Worker;

$worker = new Worker();
$worker->name = 'watcher';
$worker->reloadable = false;

$worker->onWorkerStart = function () {
    $inotify = inotify_init();
    $files = [];

    stream_set_blocking($inotify, 0);

    $dir_iterator = new RecursiveDirectoryIterator(realpath(__DIR__ . '/../src'));

    $iterator = new RecursiveIteratorIterator($dir_iterator);

    foreach ($iterator as $file) {
        if (pathinfo($file, PATHINFO_EXTENSION) != 'php') {
            continue;
        }

        $wd = inotify_add_watch($inotify, $file, IN_MODIFY);
        $files[$wd] = $file;
    }

    Worker::$globalEvent->onReadable($inotify, function ($fd) use ($inotify, $files) {
        $events = inotify_read($fd);
        if ($events) {
            foreach ($events as $ev) {
                $file = $files[$ev['wd']];
                echo $file . " update and reload\n";

                unset($files[$ev['wd']]);

                $wd = inotify_add_watch($fd, $file, IN_MODIFY);
                $files[$wd] = $file;
            }

            $masterPid = is_file(Worker::$pidFile) ? (int)file_get_contents(Worker::$pidFile) : 0;
            posix_kill($masterPid, SIGUSR1);
        }
    });
};

return $worker;
