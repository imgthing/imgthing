<?php

namespace App\Processing\Info\Option;

use App\Processing\Info\ActionInterface;
use App\Processing\Info\Context;

class Dimensions implements ActionInterface
{
    public function __invoke(Context $context): \Generator
    {
        yield 'dimensions' => [
            'width' => $context->imageContainer->image->width,
            'height' => $context->imageContainer->image->height,
        ];
    }
}
