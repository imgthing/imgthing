<?php

namespace App\Processing\Transform\Option;

use App\Processing\Transform\ActionInterface;
use App\Processing\Transform\Context;
use Jcupitt\Vips;

use function App\option;

class Background implements ActionInterface
{
    public ?array $color;

    public float $opacity;

    public function apply(array $args): void
    {
        $this->color = option('background.color', $args[0] ?? null)->hex();

        $this->opacity = option('background.opacity', $args[1] ?? null, '100')->percent();
    }

    public function __invoke(Context $context): void
    {
        $image = $context->image;

        if (!$image->hasAlpha()) {
            return;
        }

        $layer = Vips\Image::black($image->width, $image->height)
            ->add($this->color)
            ->copy(['interpretation' => Vips\Interpretation::SRGB]);

        if ($this->opacity < 1) {
            $layer[] = 255;
            $layer = $layer->multiply([1, 1, 1, $this->opacity]);
        }

        $image = $layer->composite2($image, Vips\BlendMode::OVER);

        if ($this->opacity === 1.0) {
            $image = $image->flatten();
        }

        $context->image = $image;
    }
}
