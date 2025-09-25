<?php

namespace App\Processing;

use App\Frame\Frame;
use App\Service\LoggerService;
use Jcupitt\Vips;

class Shrinker
{
    public function __construct(
        private LoggerService $logger,
    ) {}

    public function shrink(string $source, string $loader, float $scale): ?ImageContainer
    {
        return match ($loader) {
            'jpegload' => $this->shrinkJpeg($source, $scale),
            'webpload' => $this->shrinkWebp($source, $scale),
            'heifload' => $this->shrinkHEIC($source, $scale),
            default => null,
        };
    }

    protected function shrinkJpeg(string $source, float $scale): ?ImageContainer
    {
        $shrink = match (true) {
            $scale >= 8.0 => 8,
            $scale >= 4.0 => 4,
            $scale >= 2.0 => 2,
            default => false
        };

        if (false === $shrink) {
            return null;
        }

        $this->logger->info(sprintf('Shrinking %s by %d', $source, $shrink));

        $image = Vips\Image::jpegload(
            $source,
            ['access' => Vips\Access::SEQUENTIAL, 'shrink' => $shrink],
        );

        return new ImageContainer($image);
    }

    protected function shrinkWebp(string $source, float $scale): ?ImageContainer
    {
        if ($scale < 1) {
            return null;
        }

        $this->logger->info(sprintf('Shrinking %s by %d', $source, $scale));

        $image = Vips\Image::webpload(
            $source,
            ['access' => Vips\Access::SEQUENTIAL, 'scale' => 1 / $scale],
        );

        return new ImageContainer($image);
    }

    protected function shrinkHEIC(string $source, float $scale): ?ImageContainer
    {
        $original = Vips\Image::heifload(
            $source,
            ['access' => Vips\Access::SEQUENTIAL, 'thumbnail' => false],
        );

        $thumbnail = Vips\Image::heifload(
            $source,
            ['access' => Vips\Access::SEQUENTIAL, 'thumbnail' => true],
        );

        $originalFrame = new Frame($original->width, $original->height);
        $thumbnailFrame = new Frame($thumbnail->width, $thumbnail->height);

        if ($thumbnailFrame->getMaxScaleDiff($originalFrame) >= 1.0) {
            return null;
        }

        $sourceScale = $originalFrame->getMinScaleDiff($thumbnailFrame);

        if ($sourceScale > $scale) {
            return null;
        }

        $this->logger->info(sprintf('Using thumbnail for %s', $source));

        return new ImageContainer($thumbnail);
    }
}
