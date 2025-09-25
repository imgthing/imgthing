<?php

declare(strict_types=1);

namespace App\Settings\Format;

use function App\env;

readonly class JxlSettings
{
    public bool $lossless;

    public function __construct()
    {
        $this->lossless = env('IMGTHING_JXL_LOSSLESS')->bool();
    }
}
