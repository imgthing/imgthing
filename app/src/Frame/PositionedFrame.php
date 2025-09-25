<?php

declare(strict_types=1);

namespace App\Frame;

use function App\drop;

class PositionedFrame extends Frame implements PositionAware
{
    public function __construct(
        protected(set) int $left,
        protected(set) int $top,
        int $width,
        int $height,
    ) {
        parent::__construct($width, $height);
    }

    public function scale(float|int $scale): static
    {
        return new PositionedFrame(
            drop($this->left * $scale),
            drop($this->top * $scale),
            drop($this->width * $scale),
            drop($this->height * $scale),
        );
    }

    public function adjust(PositionAware $inner): self
    {
        return new self(
            $this->left + $inner->left,
            $this->top + $inner->top,
            $inner->width,
            $inner->height,
        );
    }
}
