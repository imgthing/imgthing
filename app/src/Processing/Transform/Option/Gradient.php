<?php

namespace App\Processing\Transform\Option;

use App\Definition\GradientDirection;
use App\Processing\Transform\ActionInterface;
use App\Processing\Transform\Context;
use Jcupitt\Vips;

use function App\option;

class Gradient implements ActionInterface
{
    protected(set) ?array $color;

    protected(set) float $opacity;

    protected(set) int $direction;

    protected(set) float $start;

    protected(set) float $stop;

    public function apply(array $args): void
    {
        $this->color = option('gradient.color', $args[0] ?? null)->hex();

        $this->opacity = option('gradient.opacity', $args[1] ?? null, '100')->percent();

        $direction = $args[2] ?? null;
        $this->direction = 90 + (GradientDirection::tryFrom($direction ?? '')?->getAngle()
                ?? option('gradient.direction', $direction, '0')->int(-360, 360));

        $this->start = option('gradient.start', $args[3] ?? null, '0')->percent();

        $this->stop = option('gradient.stop', $args[4] ?? null, '100')->percent();
    }

    public function __invoke(Context $context): void
    {
        $image = $context->image;

        $opacity = $this->opacity;
        $color = implode(',', $this->color);
        $angle = $this->direction;
        $start = $this->start;
        $stop = $this->stop;

        $svg = <<<XML
            <svg>
                <rect x="0" y="0" width="$image->width" height="$image->height" style="fill:url(#gradient)"/>
            
                <defs>
                    <linearGradient id="gradient" gradientTransform="rotate($angle .5 .5)">
                        <stop offset="$start" stop-color="rgb($color)" stop-opacity="0"/>
                        <stop offset="$stop" stop-color="rgb($color)" stop-opacity="$opacity"/>
                    </linearGradient>
                </defs>
            </svg>
            XML;


        $overlay = Vips\Image::svgload_buffer($svg);

        $image = $image->composite2($overlay, Vips\BlendMode::OVER);

        $context->image = $image;
    }
}
