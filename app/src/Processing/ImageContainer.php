<?php

namespace App\Processing;

use App\Frame\DimensionsAware;
use App\Frame\Frame;
use App\Unit\File;
use Jcupitt\Vips;

class ImageContainer implements ImageContainerInterface
{
    public string $loader {
        get => $this->loader ??= $this->image->get('vips-loader');
    }

    public string $filename {
        get => $this->filename ??= $this->image->filename;
    }

    public int $width {
        get {
            return $this->image->width;
        }
    }

    public int $height {
        get {
            return $this->image->height;
        }
    }

    public DimensionsAware $frame {
        get {
            return new Frame($this->width, $this->height);
        }
    }

    public static function from(File $source): ImageContainer
    {
        $image = Vips\Image::newFromFile($source->filename, ['access' => Vips\Access::SEQUENTIAL]);

        return new ImageContainer($image);
    }

    public function __construct(
        public Vips\Image $image,
    ) {}
}
