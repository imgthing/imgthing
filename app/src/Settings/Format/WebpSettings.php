<?php

declare(strict_types=1);

namespace App\Settings\Format;

use function App\env;

readonly class WebpSettings
{
    public bool $lossless;
    public bool $nearLossless;
    public bool $smartSubsample;
    public int $effort;

    public function __construct()
    {
        $this->lossless = env('IMGTHING_WEBP_LOSSLESS')->bool();
        $this->nearLossless = env('IMGTHING_WEBP_NEAR_LOSSLESS')->bool();
        $this->smartSubsample = env('IMGTHING_WEBP_SMART_SUBSAMPLE')->bool();
        $this->effort = env('IMGTHING_WEBP_EFFORT')->int(0, 4);
    }
}
