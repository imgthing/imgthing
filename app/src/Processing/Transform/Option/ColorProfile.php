<?php

namespace App\Processing\Transform\Option;

use App\Processing\Transform\ActionInterface;
use App\Processing\Transform\Context;
use Jcupitt\Vips;

class ColorProfile implements ActionInterface
{
    public function __invoke(Context $context): void
    {
        $image = $context->image;

        if ($image->interpretation === Vips\Interpretation::SCRGB) {
            $image = $image->colourspace(Vips\Interpretation::SRGB);
            $context->image = $image;
        }

        if (!$image->getType('icc-profile-data')) {
            return;
        }

        $image = $image->icc_transform(Vips\Interpretation::SRGB, ['embedded' => true]);
        $context->image = $image;
    }
}
