<?php

declare(strict_types=1);

namespace App\Processing\Transform\Option;

trait GravityAware
{
    protected(set) ?Gravity $gravity = null;

    public function applyGravity(array $args, string $prefix = ''): void
    {
        ($this->gravity ??= new Gravity())->apply($args, $prefix);
    }
}
