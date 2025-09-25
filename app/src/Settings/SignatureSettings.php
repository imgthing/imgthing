<?php

declare(strict_types=1);

namespace App\Settings;

use function App\env;

readonly class SignatureSettings
{
    public string $salt;

    public string $key;

    public bool $hostAware;

    public bool $enabled;

    public function __construct()
    {
        $this->salt = env('IMGTHING_SIGNATURE_SALT')->bin();

        $this->key = env('IMGTHING_SIGNATURE_KEY')->bin();

        $this->hostAware = env('IMGTHING_SIGNATURE_HOST_AWARE')->bool();

        $this->enabled = $this->salt && $this->key;
    }
}
