<?php

namespace App\Processing\Info\Option;

use App\Exception\Option\ArgumentCountException;
use App\Exception\Option\NullValueException;
use App\Processing\Info\ActionInterface;
use App\Processing\Info\Context;
use Jcupitt\Vips;

use function App\option;

class Palette implements ActionInterface
{
    public int $size;

    public function apply(array $args): void
    {
        try {
            $this->size = option('palette.size', $args[0] ?? 1)->int(1);
        } catch (NullValueException) {
            throw new ArgumentCountException('palette');
        }
    }

    public function __invoke(Context $context): \Generator
    {
        $thumbnail = $context->thumbnail;

        if ($thumbnail->hasAlpha()) {
            $thumbnail = $thumbnail->flatten();
        }

        $binsNum = 10;
        $binSize = 256 / $binsNum;

        $hist = $thumbnail->hist_find_ndim(['bins' => $binsNum]);

        $pixel = $hist->getpoint(0, 0);
        $pixel[0] = 0;
        $pixel = Vips\Image::black(1, 1)->add($pixel);

        $hist = $hist->insert($pixel, 0, 0);

        /** @var array $max */
        $max = $hist->max([
            'size' => $this->size,
            'out_array' => true,
            'x_array' => true,
            'y_array' => true,
        ]);

        $colors = array_map(static function (int $x, int $y, float $v) use ($hist, $binSize) {
            $pixel = $hist->getpoint($x, $y);

            $z = array_search($v, $pixel, true);

            $point = [
                round(($x + 0.5) * $binSize),
                round(($y + 0.5) * $binSize),
                round(($z + 0.5) * $binSize),
            ];

            return [
                'hex' => sprintf("%02X%02X%02X", ...$point),
                'rgb' => $point,
            ];
        }, $max['x_array'], $max['y_array'], $max['out_array']);

        yield 'palette' => $colors;
    }
}
