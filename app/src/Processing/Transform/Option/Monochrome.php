<?php

namespace App\Processing\Transform\Option;

use App\Processing\Transform\ActionInterface;
use App\Processing\Transform\Context;

use function App\option;

class Monochrome implements ActionInterface
{
    use UtilsTrait;

    protected(set) array $color;

    protected(set) float $intensity;

    public function apply(array $args): void
    {
        $this->intensity = option('monochrome.intensity', $args[0] ?? null, '100')->percent();

        $this->color = option('monochrome.color', $args[1] ?? null, 'fff')->hex();
    }

    public function __invoke(Context $context): void
    {
        [$image, $alpha] = $this->extractAlpha($context->image);

        $gray = $image->colourspace('b-w');
        $gray = $gray->bandjoin([$gray, $gray])->cast('float')->divide(180);

        $mono = $image->newFromImage($this->color)->cast('float')->multiply($gray);

        $image = $this->mergeImages($image, $mono, $this->intensity);

        $context->image = $this->joinAlpha($image, $alpha);
    }
}
