<?php

namespace App\Service;

use App\Definition\Format;
use Symfony\Component\Filesystem\Filesystem;

class FilesystemService
{
    protected array $files = [];

    public function __construct(
        readonly public Filesystem $filesystem,
    ) {}

    public function tmp(?Format $format = null): string
    {
        return $this->files[] = $this->filesystem->tempnam(
            sys_get_temp_dir(),
            'imgthing_',
            $format ? ".$format->value" : '',
        );
    }

    public function flush(): void
    {
        foreach ($this->files as $file) {
            unlink($file);
        }

        $this->files = [];
    }
}
