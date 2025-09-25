<?php

namespace App\Processing\Info;

use App\Exception\ValueException;
use App\Processing\Info\Option\AverageColor;
use App\Processing\Info\Option\BlurHash;
use App\Processing\Info\Option\Dimensions;
use App\Processing\Info\Option\Palette;
use App\Processing\Info\Option\Size;

class InfoOptions
{
    public ?BlurHash $blurHash = null;
    public ?AverageColor $averageColor = null;
    public ?Palette $palette = null;
    public ?Dimensions $dimensions = null;
    public ?Size $size = null;

    public function __construct() {}

    public function apply(string $name, array $args): void
    {
        switch ($name) {
            case 'blur-hash':
            case 'bh':
                ($this->blurHash ??= new BlurHash())->apply($args);
                break;
            case 'average-color':
            case 'ac':
                ($this->averageColor ??= new AverageColor);
                break;
            case 'palette':
            case 'p':
                ($this->palette ??= new Palette)->apply($args);
                break;
            case 'dimensions':
            case 'd':
                ($this->dimensions ??= new Dimensions);
                break;
            case 'size':
            case 's':
                ($this->size ??= new Size);
                break;
            default:
                throw new ValueException(sprintf('Unknown info option: %s', $name));
        }
    }
}
