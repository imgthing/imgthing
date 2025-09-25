<?php

declare(strict_types=1);

namespace App\Definition;

enum GradientDirection: string
{
    case down = 'down';
    case up = 'up';
    case right = 'right';
    case left = 'left';

    public function getAngle(): int
    {
        return match ($this) {
            self::down => 0,
            self::up => 180,
            self::right => 90,
            self::left => -90,
        };
    }
}
