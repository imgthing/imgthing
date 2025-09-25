<?php

namespace App\Unit;

use App\Exception\File\UnprocessableFileException;
use App\Processing\ImageContainer;
use Jcupitt\Vips;

class Source
{
    public ImageContainer $imageContainer {
        get {
            try {
                $image = Vips\Image::newFromFile($this->file->filename, ['access' => Vips\Access::SEQUENTIAL]);

                return $this->imageContainer ??= new ImageContainer($image);
            } catch (Vips\Exception $exception) {
                throw new UnprocessableFileException(previous: $exception);
            }
        }
    }

    public Vips\Image $image {
        get {
            return $this->imageContainer->image;
        }

        set(Vips\Image $image) {
            $this->imageContainer->image = $image;
        }
    }

    public function __construct(
        public File $file,
    ) {}
}
