<?php

namespace App\Processing\Transform;

use App\Definition\ResizingMode;
use App\Exception\ValueException;
use App\Processing\Transform\Option\Adjust;
use App\Processing\Transform\Option\Background;
use App\Processing\Transform\Option\Blur;
use App\Processing\Transform\Option\Colorize;
use App\Processing\Transform\Option\ColorProfile;
use App\Processing\Transform\Option\Crop;
use App\Processing\Transform\Option\Dither;
use App\Processing\Transform\Option\Duotone;
use App\Processing\Transform\Option\Extend;
use App\Processing\Transform\Option\Gradient;
use App\Processing\Transform\Option\Gravity;
use App\Processing\Transform\Option\Monochrome;
use App\Processing\Transform\Option\Output;
use App\Processing\Transform\Option\Pixelate;
use App\Processing\Transform\Option\Resize;
use App\Processing\Transform\Option\Text;

class TransformOptions
{
    public ?Crop $crop = null;
    public ?Resize $resize = null;
    public ?Extend $extend = null;
    public ColorProfile $colorProfile;
    public ?Background $background = null;
    public ?Adjust $adjust = null;
    public ?Pixelate $pixelate = null;
    public ?Monochrome $monochrome = null;
    public ?Duotone $duotone = null;
    public ?Dither $dither = null;
    public ?Blur $blur = null;
    public ?Colorize $colorize = null;
    public ?Gradient $gradient = null;
    public ?Text $text = null;

    public function __construct(
        ColorProfile $colorProfile = new ColorProfile(),
        public Gravity $gravity = new Gravity(),
        public Output $output = new Output(),
    ) {
        $this->colorProfile = $colorProfile;
    }

    public function apply(string $name, array $args): void
    {
        switch ($name) {
            case 'crop':
                ($this->crop ??= new Crop)->apply($args);
                break;
            case 'resizing-type':
            case 'rt':
                ($this->resize ??= new Resize)->applyMode($args);
                break;
            case 'size':
            case 's':
                ($this->resize ??= new Resize)->applySize($args);
                break;
            case 'width':
            case 'w':
                ($this->resize ??= new Resize)->applyWidth($args);
                break;
            case 'height':
            case 'h':
                ($this->resize ??= new Resize)->applyHeight($args);
                break;
            case 'enlarge':
            case 'el':
                ($this->resize ??= new Resize)->applyEnlarge($args);
                break;
            case 'extend':
            case 'ex':
                ($this->extend ??= new Extend)->apply($args);
                break;
            case 'blur':
            case 'bl':
                ($this->blur ??= new Blur)->apply($args);
                break;
            case 'background':
            case 'bg':
                ($this->background ??= new Background)->apply($args);
                break;
            case 'gradient':
            case 'gr':
                ($this->gradient ??= new Gradient)->apply($args);
                break;
            case 'colorize':
            case 'cl':
                ($this->colorize ??= new Colorize)->apply($args);
                break;
//            case 'adjust':
//                ($this->colorize ??= new Colorize)->apply($args);
//                break;
            case 'contrast':
                ($this->adjust ??= new Adjust)->applyContrast($args);
                break;
            case 'brightness':
                ($this->adjust ??= new Adjust)->applyBrightness($args);
                break;
            case 'saturation':
                ($this->adjust ??= new Adjust)->applySaturation($args);
                break;
            case 'pixelate':
            case 'px':
                ($this->pixelate ??= new Pixelate)->apply($args);
                break;
            case 'monochrome':
            case 'mc':
                ($this->monochrome ??= new Monochrome)->apply($args);
                break;
            case 'duotone':
            case 'dt':
                ($this->duotone ??= new Duotone)->apply($args);
                break;
            case 'dither':
            case 'dz':
                ($this->dither ??= new Dither)->apply($args);
                break;
            case 'dither-strength':
            case 'dzs':
                ($this->dither ??= new Dither)->applyStrength($args);
                break;
            case 'text':
            case 't':
                ($this->text ??= new Text)->apply($args);
                break;
            case 'text-indents':
            case 'ti':
                ($this->text ??= new Text)->applyIndents($args);
                break;
            case 'max-width':
            case 'mw':
                $this->output->applyMaxWidth($args);
                break;
            case 'max-height':
            case 'mh':
                $this->output->applyMaxHeight($args);
                break;
            case 'quality':
            case 'q':
                $this->output->applyQuality($args);
                break;
            case 'quality-settings':
            case 'qs':
                $this->output->applyQualitySettings($args);
                break;
            case 'dpr':
            case 'x':
                $this->output->applyDpr($args);
                break;
            case 'format':
            case 'ft':
                $this->output->applyFormat($args);
                break;
            case 'no-cache':
            case 'nc':
                $this->output->applyNoCache($args);
                break;
            default:
                if (ResizingMode::tryFrom($name)) {
                    ($this->resize ??= new Resize)->applyMode([$name]);
                } else {
                    throw new ValueException(sprintf('Unknown processing option: %s', $name));
                }
        }
    }
}
