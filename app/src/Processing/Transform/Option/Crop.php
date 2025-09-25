<?php

namespace App\Processing\Transform\Option;

use App\Frame\DimensionsAware;
use App\Frame\Frame;
use App\Frame\PositionAware;
use App\Processing\Transform\ActionInterface;
use App\Processing\Transform\Context;
use App\Processing\Transform\PrepareInterface;
use Jcupitt\Vips;

use function App\drop;
use function App\option;

class Crop implements PrepareInterface, ActionInterface
{
    use GravityAware;

    public int $width;

    public int $height;

    public DimensionsAware $frame;

    public function apply(array $args): void
    {
        $this->width = option('crop.width', $args[0] ?? null)->int();

        $this->height = option('crop.height', $args[1] ?? null)->int();

        if (count($args) > 2) {
            $this->applyGravity(array_slice($args, 2), 'crop.');
        }

        $this->updateFrame();
    }

    protected function updateFrame(): void
    {
        $this->frame = new Frame($this->width, $this->height);
    }

    public function scale(float $scale): void
    {
        $this->width = drop($this->width * $scale);
        $this->height = drop($this->height * $scale);
        $this->updateFrame();
    }

    public function prepare(Context $context): void
    {
        $outer = $context->workingFrame;
        $inner = new Frame($this->width, $this->height)->cut($outer);

        if ($inner->equals($outer)) {
            return;
        }

        $gravity = $this->gravity ?? $context->options->gravity;

        $crop = $outer->crop($inner, $gravity);

        $context->crop($crop);

        $context->options->resize ??= new Resize($crop->width, $crop->height);
    }

    public function __invoke(Context $context): void
    {
        if (!$context->crops) {
            return;
        }

        $image = $context->image;

        foreach ($context->crops as $crop) {
            if ($crop instanceof PositionAware) {
                $image = $image->crop($crop->left, $crop->top, $crop->width, $crop->height);
                continue;
            }

            $image = $image->copyMemory()->smartcrop($crop->width, $crop->height, [
                'interesting' => Vips\Interesting::ATTENTION,
            ]);
        }

        $context->image = $image;
    }
}
