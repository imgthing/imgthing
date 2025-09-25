<?php

namespace App\Frame;

use App\Processing\Transform\Option\Gravity;

interface DimensionsAware
{
    public float $ratio {
        get;
    }

    public int $width {
        get;
    }

    public int $height {
        get;
    }

    public function getMaxScaleDiff(self $frame): float;

    public function getMinScaleDiff(self $frame): float;

    public function scale(float|int $scale): static;

    public function equals(self $outer): bool;

    public function fits(self $outer): bool;

    public function fit(self $outer, bool $greedy = false): self;

    public function cut(self $outer): self;

    public function crop(self $inner, Gravity $gravity): DimensionsAware|PositionAware;
}
