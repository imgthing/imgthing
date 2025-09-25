<?php

namespace App\Processing\Info;

use App\Frame\Frame;
use App\Processing\ImageContainer;
use App\Processing\Shrinker;
use Jcupitt\Vips;

class Context
{
    private ImageContainer $thumbnailContainer {
        get {
            if ($this->thumbnailContainer ?? null) {
                return $this->thumbnailContainer;
            }

            $thumbnailFrame = new Frame(100, 100);
            $originalFrame = $this->imageContainer->frame;

            $shrinkScale = $originalFrame->getMinScaleDiff($thumbnailFrame);

            $shrunk = $this->shrinker->shrink(
                $this->imageContainer->filename,
                $this->imageContainer->loader,
                $shrinkScale,
            );

            $thumbnail = $shrunk ?? $this->imageContainer;

            $scale = $thumbnailFrame->getMaxScaleDiff($thumbnail->frame);

            $thumbnail = $thumbnail->image->resize($scale, ['kernel' => Vips\Kernel::NEAREST]);

            return $this->thumbnailContainer = new ImageContainer($thumbnail);
        }
    }

    public Vips\Image $thumbnail {
        get => $this->thumbnailContainer->image->cache();
    }

    public function __construct(
        readonly public ImageContainer $imageContainer,
        readonly public InfoOptions $options,
        private Shrinker $shrinker,
    ) {}
}
