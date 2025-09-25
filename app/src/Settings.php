<?php

declare(strict_types=1);

namespace App;

use App\Definition\LogLevel;
use App\Settings\FormatsSettings;
use App\Settings\SourceSettings;
use App\Settings\SignatureSettings;

readonly class Settings
{
    public array $presets;
    public LogLevel $logLevel;
    public int $workers;

    public function __construct(
        public FormatsSettings $formats = new FormatsSettings(),
        public SourceSettings $source = new SourceSettings(),
        public SignatureSettings $signature = new SignatureSettings(),
    ) {
        $this->presets = env('IMGTHING_PRESETS')->presets();
        $this->logLevel = env('IMGTHING_LOG_LEVEL')->logLevel();
        $this->workers = env('IMGTHING_WORKERS')->int(1);
    }
}
