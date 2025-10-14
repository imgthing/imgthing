<?php

namespace App\Processing\Transform\Option;

use App\Definition\Format;

use App\Processing\Transform\Context;
use App\Processing\Transform\PrepareInterface;
use App\Processing\Transform\ActionInterface;

use function App\option;

class Output implements PrepareInterface, ActionInterface
{
    protected(set) int $dpr = 1;

    protected(set) ?Format $format = null;

    protected(set) ?int $quality = null;

    protected(set) array $qualitySettings = [];

    protected(set) bool $noCache = false;

    protected(set) ?int $maxWidth = null;

    protected(set) ?int $maxHeight = null;

    public function applyMaxWidth(array $args): void
    {
        $this->maxWidth = option('max-width', $args[0] ?? null)->int(0);
    }

    public function applyMaxHeight(array $args): void
    {
        $this->maxHeight = option('max-height', $args[0] ?? null)->int(0);
    }

    public function applyDpr(array $args): void
    {
        $this->dpr = option('dpr', $args[0] ?? null)->int(1, 3);
    }

    public function applyFormat(array $args): void
    {
        $this->format = option('format', $args[0] ?? null)->format();
    }

    public function applyQuality(array $args): void
    {
        $value = $args ? urldecode(implode(',', $args)) : null;
        $this->quality = option('quality', $value)->int(1, 100);
    }

    public function applyQualitySettings(array $args): void
    {
        $value = $args ? urldecode(implode(',', $args)) : null;
        $this->qualitySettings = option('quality', $value)->quality();
    }

    public function applyNoCache(array $args): void
    {
        $this->noCache = option('no-cache', $args[0] ?? null, 'true')->bool();
    }

    public function prepare(Context $context): void
    {
        if ($this->dpr > 1) {
            $context->targetFrame = $context->targetFrame->scale($this->dpr);
            $context->requestedFrame = $context->requestedFrame?->scale($this->dpr);
        }

        $this->format ??= $context->image->hasAlpha() ? Format::PNG : Format::JPEG;
    }

    public function __invoke(Context $context): void
    {
        $targetFrame = $context->targetFrame;

        $maxWidth = $this->maxWidth ? $this->maxWidth * $this->dpr : $targetFrame->width;
        $maxHeight = $this->maxHeight ? $this->maxHeight * $this->dpr : $targetFrame->height;

        $scale = min($maxWidth / $targetFrame->width, $maxHeight / $targetFrame->height);

        if ($scale >= 1.0) {
            return;
        }

        $image = $context->image->resize($scale);

        $context->image = $image;
    }
}
