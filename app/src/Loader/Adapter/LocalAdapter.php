<?php

namespace App\Loader\Adapter;

use App\Exception\SourceException;
use App\Settings\Source\LocalSourceSettings;
use App\Unit\File;

class LocalAdapter implements LoaderInterface
{
    public function __construct(
        protected LocalSourceSettings $settings,
    ) {}

    public function load(string $source): File
    {
        if (!preg_match('/local:\/\/(?P<source>[\w-]\S*)/', $source, $matches)) {
            throw new SourceException('Invalid local source', 400);
        }

        $filename = $this->settings->root . $matches['source'];

        if (file_exists($filename)) {
            return File::from($this->settings->root . $matches['source']);
        }

        throw new SourceException('Source not found', 404);
    }
}
