<?php

namespace App\Settings\Source;

use function App\env;

readonly class LocalSourceSettings
{
    public string $root;

    public function __construct()
    {
        $this->root = env('IMGTHING_LOCAL_ROOT')->value;
    }
}
