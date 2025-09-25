<?php

declare(strict_types=1);

namespace App\Processing\Transform\Option;

class TextBlock
{
    public function __construct(
        protected(set) string $text,
        protected(set) Gravity $gravity = new Gravity(),
    ) {}
}
