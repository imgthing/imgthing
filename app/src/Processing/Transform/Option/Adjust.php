<?php

namespace App\Processing\Transform\Option;

use App\Processing\Transform\ActionInterface;
use App\Processing\Transform\Context;
use Jcupitt\Vips;

use function App\option;

class Adjust implements ActionInterface
{
    use UtilsTrait;

    protected(set) ?float $contrast = null;

    protected(set) ?int $brightness = null;

    protected(set) ?int $saturation = null;

    public function applyContrast(array $args): void
    {
        $this->contrast = option('adjust.contrast', $args[0] ?? null)->float(0);
    }

    public function applyBrightness(array $args): void
    {
        $this->brightness = option('adjust.brightness', $args[0] ?? null)->int();
    }

    public function applySaturation(array $args): void
    {
        $this->saturation = option('adjust.saturation', $args[0] ?? null)->int();
    }

    public function __invoke(Context $context): void
    {
        [$image, $alpha] = $this->extractAlpha($context->image);

        $image = $this->clip($image);

        if (null !== $this->contrast) {
            $image = $this->doContrast($image);
        }

        if (null !== $this->brightness) {
            $image = $this->doBrightness($image);
        }

        if (null !== $this->saturation) {
            $image = $this->doSaturation($image);
        }

        $context->image = $this->joinAlpha($image, $alpha);
    }

    private function doContrast(Vips\Image $image): Vips\Image
    {
        $offset = 128 * (1.0 - $this->contrast);

        return $image->linear([$this->contrast], [$offset]);
    }

    private function doBrightness(Vips\Image $image): Vips\Image
    {
        return $image->linear([1], [$this->brightness]);
    }

    private function doSaturation(Vips\Image $image): Vips\Image
    {
        return $image
            ->colourspace(Vips\Interpretation::LCH)
            ->linear([1, $this->saturation, 1], [0, 0, 0])
            ->colourspace(Vips\Interpretation::SRGB)
            ->cast(Vips\BandFormat::UCHAR);
    }
}
