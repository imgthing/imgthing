<?php

namespace App\Settings\Source;

use function App\env;

readonly class HttpSourceSettings
{
    public int $timeout;

    public function __construct()
    {
        $this->timeout = env('IMGTHING_SOURCE_HTTP_TIMEOUT')->int(0);
    }
}
