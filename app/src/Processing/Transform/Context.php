<?php

namespace App\Processing\Transform;

use App\Frame\DimensionsAware;
use App\Frame\PositionAware;
use App\Processing\ImageContainer;
use Jcupitt\Vips;

class Context
{
    /** @var list<DimensionsAware> */
    protected(set) array $crops = [];

    public ?DimensionsAware $requestedFrame = null;
    public DimensionsAware $workingFrame;
    public DimensionsAware $targetFrame;

    public Vips\Image $image {
        get {
            return $this->imageContainer->image;
        }

        set(Vips\Image $image) {
            $this->imageContainer->image = $image;
        }
    }

    public function __construct(
        protected(set) ImageContainer $imageContainer,
        readonly public TransformOptions $options,
    ) {
        $this->workingFrame =
        $this->targetFrame =$this->imageContainer->frame;
    }

    public function updateFrame(DimensionsAware $frame): self
    {
        $this->workingFrame =
        $this->targetFrame =$frame;

        return $this;
    }

    public function crop(DimensionsAware|PositionAware $crop): self
    {
        if (!count($this->crops)) {
            $this->crops[] = $crop;

            $this->updateFrame($crop);
            return $this;
        }

        $lastKey = array_key_last($this->crops);
        $last = &$this->crops[$lastKey];

        if ($crop instanceof PositionAware && $last instanceof PositionAware) {
            $last = $last->adjust($crop);
        } else {
            $this->crops[] = $crop;
        }

        $this->updateFrame($crop);
        return $this;
    }

    public function replaceImageContainer(ImageContainer $imageContainer): void
    {
        if ($imageContainer === $this->imageContainer) {
            return;
        }

        $scale = $imageContainer->frame->getMinScaleDiff($this->imageContainer->frame);

        array_walk($this->crops, static function (DimensionsAware &$crop) use ($scale) {
            $crop = $crop->scale($scale);
        });

        $this->imageContainer = $imageContainer;
        $this->workingFrame = $this->workingFrame->scale($scale);
    }
}
