<?php

namespace App\Loader;

use App\Exception\SourceException;
use App\Loader\Adapter\HttpAdapter;
use App\Loader\Adapter\LocalAdapter;
use App\Loader\Adapter\S3Adapter;
use App\Unit\File;

class Loader
{
    public function __construct(
        public LocalAdapter $local,
        public HttpAdapter $http,
        public S3Adapter $s3,
    ) {}

    /**
     * @throws SourceException
     */
    public function load(string $source): File
    {
        if (!preg_match('/^(?P<scheme>[a-z0-9]+):\//', $source, $matches)) {
            throw new SourceException('Empty scheme', 400);
        }

        $adapter = match ($matches['scheme']) {
            'local' => $this->local,
            'https', 'http' => $this->http,
            's3' => $this->s3,
            default => throw new SourceException(sprintf('Unknown scheme: %s', $matches['scheme']), 400),
        };

        return $adapter->load($source);
    }
}
