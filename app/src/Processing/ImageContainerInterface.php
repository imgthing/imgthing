<?php

namespace App\Processing;

use Jcupitt\Vips;

interface ImageContainerInterface
{
    public Vips\Image $image {
        get;
    }
}
