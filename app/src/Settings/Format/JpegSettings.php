<?php

declare(strict_types=1);

namespace App\Settings\Format;

use App\Definition\SubsampleMode;

use function App\env;

readonly class JpegSettings
{
    public bool $progressive;
    public SubsampleMode $subsampleMode;

    public function __construct()
    {
        $this->progressive = env('IMGTHING_JPEG_PROGRESSIVE')->bool();
        $this->subsampleMode = env('IMGTHING_JPEG_SUBSAMPLE_MODE')->subsampleMode();
    }
}
