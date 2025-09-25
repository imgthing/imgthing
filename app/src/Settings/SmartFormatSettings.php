<?php

declare(strict_types=1);

namespace App\Settings;

use function App\env;

class SmartFormatSettings
{
    public bool $enabled {
        get => $this->jxlDetection || $this->avifDetection || $this->webpDetection;
    }

    protected(set) bool $jxlDetection;
    protected(set) bool $avifDetection;
    protected(set) bool $webpDetection;

    public function __construct()
    {
        $this->jxlDetection = env('IMGTHING_ENABLE_JXL_DETECTION')->bool();
        $this->avifDetection = env('IMGTHING_ENABLE_AVIF_DETECTION')->bool();
        $this->webpDetection = env('IMGTHING_ENABLE_WEBP_DETECTION')->bool();
    }
}
