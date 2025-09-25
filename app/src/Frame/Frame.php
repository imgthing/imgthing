<?php

declare(strict_types=1);

namespace App\Frame;

use App\Definition\GravityType;
use App\Processing\Transform\Option\Gravity;

use function App\drop;

class Frame implements DimensionsAware
{
    public float $ratio {
        get {
            return $this->width / $this->height;
        }
    }

    public function __construct(
        protected(set) int $width,
        protected(set) int $height,
    ) {}

    public function getMaxScaleDiff(DimensionsAware $frame): float
    {
        return max($this->width / $frame->width, $this->height / $frame->height);
    }

    public function getMinScaleDiff(DimensionsAware $frame): float
    {
        return min($this->width / $frame->width, $this->height / $frame->height);
    }

    public function scale(float|int $scale): static
    {
        return new Frame(
            drop($this->width * $scale),
            drop($this->height * $scale),
        );
    }

    public function equals(DimensionsAware $outer): bool
    {
        return $this->width === $outer->width && $this->height === $outer->height;
    }

    public function fits(DimensionsAware $outer): bool
    {
        return ($this->width <= $outer->width) && ($this->height <= $outer->height);
    }

    public function fit(DimensionsAware $outer, bool $greedy = false): DimensionsAware
    {
        if ($greedy) {
            if ($this->ratio === $outer->ratio) {
                return $outer;
            }
        } elseif ($this->fits($outer)) {
            return $this;
        }

        $scale = $this->getMaxScaleDiff($outer);

        return new Frame(
            drop($this->width / $scale),
            drop($this->height / $scale),
        );
    }

    public function cut(DimensionsAware $outer): DimensionsAware
    {
        if ($this->fits($outer)) {
            return $this;
        }

        if ($outer->fits($this)) {
            return $outer;
        }

        $width = min($this->width, $outer->width);
        $height = min($this->height, $outer->height);

        return new Frame($width, $height);
    }

    public function crop(DimensionsAware $inner, Gravity $gravity): DimensionsAware|PositionAware
    {
        if (!$inner->fits($this)) {
            throw new \RuntimeException('The frame does not fit into another one');
        }

        if (GravityType::smart === $gravity->type) {
            return $inner;
        }

        $offsetX = $gravity->offsetX;
        $offsetY = $gravity->offsetY;

        $left = match ($gravity->type) {
            GravityType::center, GravityType::north, GravityType::south =>
                ($this->width - $inner->width) / 2,
            GravityType::east, GravityType::northEast, GravityType::southEast =>
                $this->width - $inner->width,
            GravityType::focusPoint =>
                (abs($offsetX) < 1 ? $this->width * $offsetX : $offsetX) - ($inner->width / 2),
            default => 0
        };

        $top = match ($gravity->type) {
            GravityType::center, GravityType::west, GravityType::east, =>
                ($this->height - $inner->height) / 2,
            GravityType::south, GravityType::southWest, GravityType::southEast =>
                $this->height - $inner->height,
            GravityType::focusPoint =>
                (abs($offsetY) < 1 ? $this->height * $offsetY : $offsetY) - ($inner->height / 2),
            default => 0
        };

        if (GravityType::focusPoint !== $gravity->type) {
            if (abs($offsetX) < 1) {
                $offsetX = $this->width * $offsetX;
            }

            if (abs($offsetY) < 1) {
                $offsetY = $this->height * $offsetY;
            }

            $left += $offsetX;
            $top += $offsetY;
        }

        $left = max(0, drop($left));
        $top = max(0, drop($top));

        if ($left + $inner->width > $this->width) {
            $left = $this->width - $inner->width;
        }

        if ($top + $inner->height > $this->height) {
            $top = $this->height - $inner->height;
        }

        return new PositionedFrame($left, $top, $inner->width, $inner->height);
    }
}
