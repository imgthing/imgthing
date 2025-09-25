<?php

namespace App\Processing\Transform\Option;

use App\Processing\Transform\ActionInterface;
use App\Processing\Transform\Context;

use App\Processing\Transform\PrepareInterface;

use function App\drop;
use function App\option;

class Pixelate implements PrepareInterface, ActionInterface
{
    protected(set) int $size;

    public function apply(array $args)
    {
        $this->size = option('pixelate.size', $args[0] ?? null, 5)->int(2);
    }

    public function prepare(Context $context): void
    {
        $dpr = $context->options->output->dpr;

        if($dpr === 1){
            return;
        }

        $this->size *= $dpr;
    }

    public function __invoke(Context $context): void
    {
        $image = $context->image;
        $targetFrame = $context->targetFrame;

        $width = $targetFrame->width;
        $newWidth = max(1, drop($width / $this->size));

        $image = $image->resize((float)$newWidth / $width);

        $image = $image->resize((float)$width / $newWidth, ["kernel" => "nearest",]);

        $context->image = $image;
    }
}
