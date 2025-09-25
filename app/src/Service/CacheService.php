<?php

namespace App\Service;

class CacheService
{
    public const int MAX_IDLE_TIME = 60 * 60;

    protected string $dir;

    public function __construct()
    {
        $this->dir = realpath(__DIR__ . '/../..').'/cache';

        if (!file_exists($this->dir)) {
            mkdir($this->dir, recursive: true);
        }
    }

    public function filename(string $key): string
    {
        return $this->dir . '/' . $key;
    }

    public function cleanUp(): void
    {
        $time = time();

        foreach (@scandir($this->dir, SCANDIR_SORT_NONE) ?: [] as $file) {
            if ('.' !== $file && '..' !== $file) {
                $path = $this->dir . '/' . $file;

                if ($time - fileatime($path) > self::MAX_IDLE_TIME) {
                    unlink($path);
                }
            }
        }
    }
}
