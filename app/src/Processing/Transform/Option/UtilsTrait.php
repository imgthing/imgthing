<?php

namespace App\Processing\Transform\Option;

use Jcupitt\Vips;

trait UtilsTrait
{
    /**
     * @param Vips\Image $image
     * @return array{null|Vips\Image,Vips\Image}
     */
    private function extractAlpha(Vips\Image $image): array
    {
        if ($image->hasAlpha()) {
            $alpha = $image->extract_band(3);
            $image = $image->extract_band(0, ['n' => 3]);

            return [$image, $alpha];
        }

        return [$image, null];
    }

    private function joinAlpha(Vips\Image $image, ?Vips\Image $alpha): Vips\Image
    {
        $image = $alpha ? $image->bandjoin($alpha) : $image;
        return $image->cast('uchar');
    }

    private function clip(VIps\Image $image): Vips\Image
    {
        if ($image->format !== Vips\BandFormat::UCHAR) {
            if ($image->format === Vips\BandFormat::FLOAT || $image->format === Vips\BandFormat::DOUBLE) {
                $image = $image->linear([255], [0]);
            }

            $image = $image->cast(Vips\BandFormat::UCHAR);
        }

        return $image;
    }

    private function toLinearRGB(Vips\Image $image): Vips\Image
    {
        return $image->colourspace('scrgb')->cast('float')->divide(255.0);
    }

    function fromLinearRgb01(Vips\Image $image): Vips\Image
    {
        // линейный 0..1 -> sRGB 0..255
        $lin01 = $this->clamp01($image);
        $lin255 = $lin01->linear([255.0], [0.0]);
        return $lin255->colourspace('srgb')->cast('uchar');
    }


    /** clamp к [0,1] без clip() */
    function clamp01(Vips\Image $f): Vips\Image
    {
        $zero = $f->newFromImage([0.0]);
        $one = $f->newFromImage([1.0]);

        $hi = $f->more($one);
        $f = $hi->ifthenelse($one, $f, ['blend' => true]);

        $lo = $f->less($zero);
        $f = $lo->ifthenelse($zero, $f, ['blend' => true]);

        return $f;
    }

    private function mergeImages(Vips\Image $image1, Vips\Image $image2, float $intensity): Vips\Image
    {
        if ($intensity < 1.0) {
            return $image1->cast('float')->linear([1.0 - $this->intensity], [0])->add(
                $image2->linear([$this->intensity], [0]),
            );
        }

        return $image2;
    }
}
