<?php

namespace App\Processing\Transform\Option;

use App\Processing\Transform\ActionInterface;
use App\Processing\Transform\Context;

use function App\option;

class Duotone implements ActionInterface
{
    use UtilsTrait;

    protected(set) array $color1;

    protected(set) array $color2;

    protected(set) float $intensity;

    public function apply(array $args): void
    {
        $this->intensity = option('duotone.intensity', $args[0] ?? null, '100')->percent();

        $this->color1 = option('duotone.color1', $args[1] ?? null, '000')->hex();

        $this->color2 = option('duotone.color2', $args[2] ?? null, 'fff')->hex();
    }

    public function __invoke(Context $context): void
    {
        $image = $context->image;

        [$image, $alpha] = $this->extractAlpha($image);

        $gray = $image->colourspace('b-w')->cast('float')->divide(255);
        $gray = $gray->bandjoin([$gray, $gray]);

        $color1 = $image->newFromImage($this->color1)->cast('float');
        $color2 = $image->newFromImage($this->color2)->cast('float');

        $duo = $color1->multiply($gray->linear([-1], [1]))->add($color2->multiply($gray));

        $image = $this->mergeImages($image, $duo, $this->intensity);

        $context->image = $this->joinAlpha($image, $alpha);
    }
}
