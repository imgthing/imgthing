<?php

declare(strict_types=1);

namespace App\Settings;

use App\Settings\Source\HttpSourceSettings;
use App\Settings\Source\LocalSourceSettings;

use App\Settings\Source\S3SourceSettings;

use function App\env;

readonly class SourceSettings
{
    public array $replacements;

    public string $baseScheme;

    public LocalSourceSettings $local;
    public HttpSourceSettings $http;
    public S3SourceSettings $s3;

    public function __construct()
    {
        $this->replacements = env('IMGTHING_SOURCE_REPLACEMENTS')->replacements();

        $this->baseScheme = env('IMGTHING_SOURCE_BASE_SCHEME')->value;

        $this->local = new LocalSourceSettings();

        $this->http = new HttpSourceSettings();

        $this->s3 = new S3SourceSettings();
    }
}
