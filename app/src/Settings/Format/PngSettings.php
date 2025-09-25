<?php

declare(strict_types=1);

namespace App\Settings\Format;

use function App\env;

readonly class PngSettings
{
    public bool $interlaced;
    public bool $quantize;
    public int $effort;

    public function __construct()
    {
        $this->interlaced = env('IMGTHING_PNG_INTERLACED')->bool();
        $this->quantize = env('IMGTHING_PNG_QUANTIZE')->bool();
        $this->effort = env('IMGTHING_PNG_EFFORT')->int(1, 10);
    }
}
