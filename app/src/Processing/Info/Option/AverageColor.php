<?php

namespace App\Processing\Info\Option;

use App\Processing\Info\ActionInterface;
use App\Processing\Info\Context;

class AverageColor implements ActionInterface
{
    public function __invoke(Context $context): \Generator
    {
        $thumbnail = $context->thumbnail->thumbnail_image(1, ['height' => 1]);
        $point = $thumbnail->getpoint(0, 0);

        yield 'average_color' => [
            'hex' => sprintf("%02X%02X%02X", ...$point),
            'rgb' => $point,
        ];
    }
}
