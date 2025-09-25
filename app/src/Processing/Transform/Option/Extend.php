<?php

namespace App\Processing\Transform\Option;

use App\Definition\GravityType;
use App\Exception\OptionException;
use App\Processing\Transform\ActionInterface;
use App\Processing\Transform\Context;

class Extend implements ActionInterface
{
    use GravityAware;

    public function apply(array $args): void
    {
        if (!count($args)) {
            return;
        }

        $this->applyGravity($args, 'extend.');

        if ($this->gravity->type === GravityType::smart) {
            throw new OptionException(sprintf('Invalid extend.gravity.type value: %s', $this->gravity->type->value),);
        }
    }

    public function __invoke(Context $context): void
    {
        $image = $context->image;

        $targetFrame = $context->targetFrame;
        $requestedFrame = $context->requestedFrame;

        if ($targetFrame->equals($requestedFrame)) {
            return;
        }

        $gravity = $extend->gravity ?? $context->options->gravity;

        $frame = $requestedFrame->crop($targetFrame, $gravity);

        if (!$image->hasAlpha()) {
            $image[] = 255;
        }

        $image = $image->embed(
            $frame->left,
            $frame->top,
            $requestedFrame->width,
            $requestedFrame->height,
        );

        $context->image = $image;
    }
}
