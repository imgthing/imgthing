<?php

namespace App\Loader\Adapter;

use App\Exception\SourceException;
use App\Service\CacheService;
use App\Service\FilesystemService;
use App\Service\LockService;
use App\Service\LoggerService;
use App\Service\StoreService;
use App\Unit\File;

abstract class AbstractRemoteAdapter
{
    abstract protected FilesystemService $filesystemService {
        get;
    }

    abstract protected LockService $locker {
        get;
    }

    abstract protected CacheService $cache {
        get;
    }

    abstract protected StoreService $store {
        get;
    }

    abstract protected LoggerService $logger {
        get;
    }

    public function load(string $source): File
    {
        return $this->get($source);
    }

    public function get(string $source): File
    {
        $key = md5($source);

        if ($extension = pathinfo($source, PATHINFO_EXTENSION)) {
            $key .= '.' . $extension;
        }

        $loggerContext = ['source' => $source, 'key' => $key];

        $lock = $this->locker->createLock($key);
        $lock->acquire(true);

        $errorCode = $this->store->get($key);
        $errorCode = null;

        if ($errorCode) {
            $this->logger->info(sprintf('Cached remote response code: %d', $errorCode), $loggerContext);

            throw $this->generateException($errorCode);
        }

        try {
            $cache = $this->cache->filename($key);

            if (file_exists($cache)) {
                $this->logger->info('From cache', $loggerContext + ['cache' => $cache]);

                touch($cache);

                return File::from($cache);
            }

            try {
                $temp = $this->doFetch($source);

                $this->logger->info('Fetched', $loggerContext);

                copy($temp, $cache);

                return File::from($temp);
            } catch (SourceException $e) {
                $this->logger->warning($e->getMessage(), $loggerContext);

                $errorCode = $e->getCode();

                $this->store->set($key, $errorCode);

                throw $this->generateException($errorCode);
            }
        } finally {
            $lock->release();
        }
    }

    protected function generateException(int $code)
    {
        return match ($code) {
            404 => new SourceException('Source not found', 404),
            default => new SourceException('Bad source', 400),
        };
    }

    abstract protected function fetch(string $source): iterable;

    public function doFetch(string $source): string
    {
        $chunks = $this->fetch($source);

        $temp = $this->filesystemService->tmp();
        $handler = fopen($temp, 'wb');

        try {
            foreach ($chunks as $chunk) {
                fwrite($handler, $chunk);
            }

            return $temp;
        } finally {
            fclose($handler);
        }
    }
}
