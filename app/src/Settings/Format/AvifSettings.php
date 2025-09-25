<?php

declare(strict_types=1);

namespace App\Settings\Format;

use App\Definition\SubsampleMode;

use function App\env;

readonly class AvifSettings
{
    public bool $lossless;
    public SubsampleMode $subsampleMode;
    public int $effort;

    public function __construct()
    {
        $this->lossless = env('IMGTHING_AVIF_LOSSLESS')->bool();
        $this->subsampleMode = env('IMGTHING_AVIF_SUBSAMPLE_MODE')->subsampleMode();
        $this->effort = env('IMGTHING_AVIF_EFFORT')->int(0, 9);
    }
}
