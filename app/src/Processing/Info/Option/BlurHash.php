<?php

namespace App\Processing\Info\Option;

use App\Exception\Option\ArgumentCountException;
use App\Exception\Option\NullValueException;

use App\Processing\Info\ActionInterface;

use App\Processing\Info\Context;

use kornrunner\Blurhash\Blurhash as BlurHashEncoder;
use kornrunner\Blurhash\Color;

use function App\option;

class BlurHash implements ActionInterface
{
    public int $x;

    public int $y;

    public function apply(array $args): void
    {
        try {
            $this->x = option('blurhash.x', $args[0] ?? null)->int(1, 9);
            $this->y = option('blurhash.y', $args[1] ?? null)->int(1, 9);
        } catch (NullValueException) {
            throw new ArgumentCountException('blurhash');
        }
    }

    public function __invoke(Context $context): \Generator
    {
        $thumbnail = $context->thumbnail;

        $hasAlpha = $thumbnail->hasAlpha();
        $colorParamsNum = $hasAlpha ? 4 : 3;

        $pixels = $thumbnail->writeToArray();
        $grid = [];

        for ($y = 0; $y < $thumbnail->height; $y++) {
            $row = [];

            for ($x = 0; $x < $thumbnail->width; $x++) {
                $pixel = array_splice($pixels, 0, $colorParamsNum);

                $row[] = [
                    Color::toLinear($pixel[0]),
                    Color::toLinear($pixel[1]),
                    Color::toLinear($pixel[2]),
                ];
            }

            $grid[] = $row;
        }

        yield 'blur_hash' => BlurHashEncoder::encode($grid, $this->x, $this->y, true);
    }
}
