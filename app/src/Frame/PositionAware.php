<?php

namespace App\Frame;

interface PositionAware
{
    public int $left {
        get;
    }

    public int $top {
        get;
    }

    public function adjust(self $inner): self;
}
