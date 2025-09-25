<?php

namespace App\Settings\Source;

use function App\env;

readonly class S3SourceSettings
{
    public int $timeout;

    public string $endpoint;

    public bool $pathStyleEndpoint;

    public string $region;

    public string $accessKeyId;

    public string $accessKeySecret;

    public function __construct()
    {
        $this->timeout = env('IMGTHING_SOURCE_S3_TIMEOUT')->int(0);

        $this->endpoint = env('IMGTHING_SOURCE_S3_ENDPOINT')->value;

        $this->pathStyleEndpoint = env('IMGTHING_SOURCE_S3_PATH_STYLE_ENDPOINT')->bool();

        $this->region = env('IMGTHING_SOURCE_S3_REGION')->value;

        $this->accessKeyId = env('IMGTHING_SOURCE_S3_ACCESS_KEY_ID')->value;

        $this->accessKeySecret = env('IMGTHING_SOURCE_S3_ACCESS_KEY_SECRET')->value;
    }
}
