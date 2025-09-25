<?php

namespace App\Processing\Transform\Option;

use App\Processing\Transform\ActionInterface;
use App\Processing\Transform\Context;

use function App\option;

class Blur implements ActionInterface
{
    public float $sigma;

    public function apply(array $args): void
    {
        $this->sigma = option('blur.sigma', $args[0] ?? null)->float(0, 1000);
    }

    public function __invoke(Context $context): void
    {
        $context->image = $context->image->gaussblur($this->sigma);
    }
}
