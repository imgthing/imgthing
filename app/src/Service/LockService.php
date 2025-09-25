<?php

namespace App\Service;

use Symfony\Component\Lock\LockFactory;
use Symfony\Component\Lock\LockInterface;
use Symfony\Component\Lock\Store\SemaphoreStore;

class LockService
{
    protected int $ttl = 60;
    private LockFactory $factory;

    public function __construct()
    {
        $store = new SemaphoreStore();
        $this->factory = new LockFactory($store);
    }

    public function createLock(string $resource): LockInterface
    {
        return $this->factory->createLock($resource, ttl: $this->ttl);
    }
}
