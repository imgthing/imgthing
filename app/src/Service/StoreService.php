<?php

namespace App\Service;

use Memcached;

final class StoreService
{
    private Memcached $client {
        get {
            if ($this->client ?? null) {
                return $this->client;
            }

            $client = new Memcached();

            $client->setOptions([
                Memcached::OPT_BINARY_PROTOCOL => true,
                Memcached::OPT_TCP_NODELAY => true,
                Memcached::OPT_CONNECT_TIMEOUT => 50,
                Memcached::OPT_POLL_TIMEOUT => 50,
                Memcached::OPT_RETRY_TIMEOUT => 1,
                Memcached::OPT_SERIALIZER => Memcached::SERIALIZER_IGBINARY,
            ]);

            $client->addServer('127.0.0.1', 11211, 1);

            return $this->client = $client;
        }
    }

    public function get(string $key): mixed
    {
        $value = $this->client->get($key);

        if ($value === false && $this->client->getResultCode() !== Memcached::RES_SUCCESS) {
            return null;
        }

        return $value;
    }

    public function set(string $key, $value, int $ttl = 60): bool
    {
        return $this->client->set($key, $value, $ttl);
    }
}
