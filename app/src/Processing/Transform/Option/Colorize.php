<?php

namespace App\Processing\Transform\Option;

use App\Processing\Transform\ActionInterface;
use App\Processing\Transform\Context;
use Jcupitt\Vips;

use function App\option;

class Colorize implements ActionInterface
{
    protected(set) ?array $color;

    protected(set) float $opacity;

    protected(set) bool $keepAlpha;

    public function apply(array $args): void
    {
        $this->color = option('colorize.color', $args[0] ?? null)->hex();

        $this->opacity = option('colorize.opacity', $args[1] ?? null)->percent();

        $this->keepAlpha = option('colorize.keep_alpha', $args[2] ?? null, '0')->bool();
    }

    public function __invoke(Context $context): void
    {
        $image = $context->image;
        $color = implode(',', $this->color);

        $svg = <<<XML
            <svg>
                <rect x="0" y="0" width="$image->width" height="$image->height"
                fill="rgb($color)"
                fill-opacity="{$this->opacity}"/>
            </svg>
            XML;

        $overlay = Vips\Image::svgload_buffer($svg);

        if ($this->keepAlpha && $image->hasAlpha()) {
            $overlay[3] = $image[3];
            $overlay = $overlay->multiply([1, 1, 1, $this->opacity]);
        }

        $image = $image->composite2($overlay, Vips\BlendMode::OVER);

        $context->image = $image;
    }
}
