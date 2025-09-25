<?php

namespace App\Processing\Info\Option;

use App\Processing\Info\ActionInterface;
use App\Processing\Info\Context;

class Size implements ActionInterface
{
    public function __invoke(Context $context): \Generator
    {
        yield 'size' => filesize($context->imageContainer->filename);
    }
}
