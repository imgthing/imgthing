<?php

namespace App\Processing\Transform\Option;

use App\Definition\ResizingMode;
use App\Exception\ArgumentCountException;
use App\Frame\Frame;
use App\Processing\Transform\ActionInterface;
use App\Processing\Transform\Context;
use App\Processing\Transform\PrepareInterface;
use Jcupitt\Vips;

use function App\drop;
use function App\option;

class Resize implements PrepareInterface, ActionInterface
{
    use GravityAware;

    protected(set) ResizingMode $type = ResizingMode::cover;

    protected(set) bool $enlarge = true;

    public function __construct(
        protected(set) ?int $width = null,
        protected(set) ?int $height = null,
    ) {}

    public function applyMode(array $args): void
    {
        $this->type = option('resize.mode', $args[0] ?? null)->resizingType();

        if (count($args) > 1) {
            $this->applyGravity(array_slice($args, 1), 'resize.');
        }
    }

    public function applyWidth(array $args): void
    {
        $this->width = option('resize.width', $args[0] ?? null)->int();

        if (count($args) > 1) {
            $this->applyGravity(array_slice($args, 1), 'resize.');
        }
    }

    public function applyHeight(array $args): void
    {
        $this->height = option('resize.height', $args[0] ?? null)->int();

        if (count($args) > 1) {
            $this->applyGravity(array_slice($args, 1), 'resize.');
        }
    }

    public function applyEnlarge(array $args): void
    {
        $this->enlarge = option('resize.enlarge', $args[0] ?? null, '1')->bool();

        if (count($args) > 1) {
            $this->applyGravity(array_slice($args, 1), 'resize.');
        }
    }

    public function applySize(array $args): void
    {
        switch (count($args)) {
            case 2:
                $this->applyHeight([$args[1]]);
            #no break
            case 1:
                $this->applyWidth([$args[0]]);
                break;
            default:
                throw new ArgumentCountException('size');
        }
    }

    public function prepare(Context $context): void
    {
        if (!$this->width && !$this->height) {
            return;
        }

        $virtualFrame = $context->workingFrame;

        $width = $this->width ?? ($this->type === ResizingMode::fill
            ? $virtualFrame->width
            : drop($this->height * $virtualFrame->ratio));

        $height = $this->height ?? ($this->type === ResizingMode::fill
            ? $virtualFrame->height
            : drop($this->width / $virtualFrame->ratio));

        $requestedFrame = new Frame($width, $height);

        $context->requestedFrame = $requestedFrame;

        $this->type->prepare($context);
    }

    public function __invoke(Context $context): void
    {
        $targetFrame = $context->targetFrame;

        if ($targetFrame->equals($context->workingFrame)) {
            return;
        }

        $image = $context->image;

        $image = $image->thumbnail_image(
            $targetFrame->width,
            [
                'height' => $targetFrame->height,
                'no_rotate' => true,
                'size' => Vips\Size::FORCE,
            ],
        );

        $context->workingFrame = $targetFrame;
        $context->image = $image;
    }
}
