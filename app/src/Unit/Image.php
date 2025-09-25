<?php

declare(strict_types=1);

namespace App\Unit;

use App\Frame\DimensionsAware;
use App\Frame\Frame;
use Jcupitt\Vips;

readonly class Image
{
    public DimensionsAware $frame;

    public function __construct(public Vips\Image $image)
    {
        $this->frame = new Frame($this->image->width, $this->image->height);
    }
}
