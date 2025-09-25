<?php

namespace App\Parser;

use Generator;

class Options
{
    public static function parse(string $value): Generator
    {
        if (!$settings = trim($value, '/')) {
            return;
        }

        $parts = explode('/', $settings);

        foreach ($parts as $option) {
            $args = explode(':', trim($option));

            $name = array_shift($args);

            yield $name => $args;
        }
    }
}
