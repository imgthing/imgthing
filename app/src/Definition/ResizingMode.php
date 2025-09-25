<?php

declare(strict_types=1);

namespace App\Definition;

use App\Processing\Transform\Context;

enum ResizingMode: string
{
//    case auto = 'auto';
//    case fillDown = 'fill-down';
//    case force = 'force';

    case cover = 'cover';
    case contain = 'contain';
    case fill = 'fill';
//    case fit = 'fit';

    public function prepare(Context $context): void
    {
        switch ($this) {
            case self::cover:
                $this->cover($context);
                break;
            case self::contain:
                $this->contain($context);
                break;
            case self::fill:
                $this->fill($context);
                break;
        }
    }

    private function cover(Context $context): void
    {
        $originalFrame = $context->workingFrame;
        $requestedFrame = $context->requestedFrame;

        $enlarge = $context->options->resize->enlarge;
        $gravity = $context->options->resize->gravity ?? $context->options->gravity;

        if ($enlarge || $requestedFrame->fits($originalFrame)) {
            $targetFrame = $requestedFrame;
        } else {
            $targetFrame = $requestedFrame->cut($originalFrame);
        }

        $cropFrame = $targetFrame->fit($originalFrame, true);
        $crop = $originalFrame->crop($cropFrame, $gravity);
        $context->crop($crop);

        $context->targetFrame = $targetFrame;
    }

    protected function contain(Context $context): void
    {
        $workingFrame = $context->workingFrame;
        $requestedFrame = $context->requestedFrame;

        $enlarge = $context->options->resize->enlarge;

        $frame = $workingFrame->fit($requestedFrame, $enlarge);

        $context->targetFrame = $frame;
    }

    protected function fill(Context $context): void
    {
        $workingFrame = $context->workingFrame;
        $requestedFrame = $context->requestedFrame;

        $enlarge = $context->options->resize->enlarge;

        if ($enlarge || $requestedFrame->fits($workingFrame)) {
            $targetFrame = $requestedFrame;
        } else {
            $targetFrame = $requestedFrame->fit($workingFrame);
        }

        $context->targetFrame = $targetFrame;
    }
}
