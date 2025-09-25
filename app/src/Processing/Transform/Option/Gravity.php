<?php

declare(strict_types=1);

namespace App\Processing\Transform\Option;

use App\Definition\GravityType;

use function App\option;

class Gravity
{
    protected(set) GravityType $type = GravityType::center;

    protected(set) float $offsetX = 0;

    protected(set) float $offsetY = 0;

    public function apply(array $args, string $prefix = ''): void
    {
        $this->type = option($prefix . 'gravity.type', $args[0] ?? null, 'ce')->gravityType();

        $this->offsetX = option($prefix . 'gravity.offsetX', $args[1] ?? null, '0')->float();

        $this->offsetY = option($prefix . 'gravity.offsetY', $args[2] ?? null, '0')->float();
    }
}
