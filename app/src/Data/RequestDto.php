<?php

namespace App\Data;

use App\Processing\Info\InfoOptions;
use App\Processing\Transform\TransformOptions;

readonly class RequestDto
{
    public function __construct(
        public ?TransformOptions $transformOptions,
        public ?InfoOptions $infoOptions,
        public string $source,
    ) {}
}
