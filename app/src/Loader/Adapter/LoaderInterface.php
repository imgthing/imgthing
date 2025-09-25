<?php

namespace App\Loader\Adapter;

use App\Exception\SourceException;
use App\Unit\File;

interface LoaderInterface
{
    /**
     * @throws SourceException
     */
    public function load(string $source): File;
}
