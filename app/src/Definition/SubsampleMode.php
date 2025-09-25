<?php

namespace App\Definition;

use Jcupitt\Vips;

enum SubsampleMode: string
{
    case auto = Vips\ForeignSubsample::AUTO;
    case on = Vips\ForeignSubsample::ON;
    case off = Vips\ForeignSubsample::OFF;
}
