<?php

namespace App\Processing\Transform\Option;

use App\Definition\Bayer;
use App\Frame\DimensionsAware;
use App\Processing\Transform\ActionInterface;
use App\Processing\Transform\Context;
use Jcupitt\Vips;

use function App\option;

class Dither implements ActionInterface
{
    use UtilsTrait;

    protected(set) Bayer $order = Bayer::m4;

    protected(set) array $colors = [];

    protected(set) float $gamma = 1.0;

    protected(set) float $curve = 1.0;

    protected(set) float $shadow = 1.0;

    protected(set) float $highlight = 1.0;

    public function apply(array $args): void
    {
        $this->order = option('dither.size', $args[0] ?? null, $this->order->value)->bayer();

        foreach (array_slice($args, 1) + ['fff', '000'] as $i => $hex) {
            $this->colors[] = option(sprintf('dither.color[%d]', $i), $hex)->hex();
        }
    }

    public function applyStrength(array $args): void
    {
        $this->gamma = option('dither-strength.gamma', $args[0] ?? null, $this->gamma)->float();

        $this->curve = option('dither-strength.curve', $args[1] ?? null, $this->curve)->float();

        $this->shadow = option('dither-strength.shadow', $args[2] ?? null, $this->shadow)->float();

        $this->highlight = option('dither-strength.highlight', $args[3] ?? null, $this->highlight)->float();
    }

    public function __invoke(Context $context): void
    {
        [$image, $alpha] = $this->extractAlpha($context->image);

        $luma = $image->colourspace('b-w')->cast('float')->divide(255.0);

        if ($this->gamma !== 1.0) {
            $luma = $luma->pow($this->gamma);
        }

        $strength = $this->curve === 1.0 ? $luma : $luma->pow($this->curve);
        $strength = $strength->linear([$this->highlight - $this->shadow], [$this->shadow]);

        $thr = $this->thresholdFromMatrix(
            $context->targetFrame,
            $this->order,
            $context->options->output->dpr,
        );

        $paletteSize = count($this->colors);

        $noise = $thr->linear([1.0], [-0.5])->multiply($strength);
        $idx = $luma->linear([$paletteSize], [0])->add($noise)->add(0.5)->floor()->cast('uchar');

//        $cap = $idx->moreeq($paletteSize - 1);
//        $idx = $cap->ifthenelse($idx->newFromImage($paletteSize - 1), $idx, ['blend' => true]);
        $idx = $idx->linear([-1], [$paletteSize - 1]);

        $lut = $this->buildLUT($this->colors);
        $dithered = $idx->maplut($lut);

        $context->image = $this->joinAlpha($dithered, $alpha);
    }

    function thresholdFromMatrix(DimensionsAware $frame, Bayer $order, int $scale = 1): Vips\Image
    {
        $min = INF;
        $max = -INF;
        foreach ($order->matrix() as $row) {
            foreach ($row as $v) {
                if ($v < $min) {
                    $min = $v;
                }
                if ($v > $max) {
                    $max = $v;
                }
            }
        }

        $threshold = Vips\Image::newFromArray($order->matrix());//->cast('float');

        if ($max > $min) {
            $threshold = $threshold->linear([1.0 / ($max - $min)], [-$min / ($max - $min)]);
        } else {
            $threshold = $threshold->newFromImage([0.0]);
        }

        if ($scale > 1) {
            $threshold = $threshold->resize($scale, ['kernel' => 'nearest']);
        }

        $rx = (int)ceil($frame->width / $threshold->width);
        $ry = (int)ceil($frame->height / $threshold->height);

        return $threshold->replicate($rx, $ry)->crop(0, 0, $frame->width, $frame->height);
    }

    function buildLUT(array $palette): Vips\Image
    {
        $k = max(1, count($palette));

        $rowR = $rowG = $rowB = [];

        for ($i = 0; $i < 256; $i++) {
            [$r, $g, $b] = $palette[min($i, $k - 1)];
            $rowR[] = $r;
            $rowG[] = $g;
            $rowB[] = $b;
        }

        return Vips\Image::newFromArray([$rowR])
            ->bandjoin([
                Vips\Image::newFromArray([$rowG]),
                Vips\Image::newFromArray([$rowB]),
            ]);//->cast('uchar');
    }
}
