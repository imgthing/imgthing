<?php

namespace App\Parser;

use App\Definition\Format;

class Quality
{
    public const string ALL = '*';

    protected const array DEFAULT = [self::ALL => [self::ALL => 100]];

    public static function parse(string $value): array
    {
        $sanitized = str_replace(' ', '', $value);

        if (!$sanitized) {
            return self::DEFAULT;
        }

        $parts = preg_split('/[=,]/', $sanitized, flags: PREG_SPLIT_NO_EMPTY);

        return self::parseParts(...$parts);
    }

    public static function parseParts(string ...$parts): array
    {
        if (!$partsCount = count($parts)) {
            return [];
        }

        $list = [];

        for ($i = 0; $i <= $partsCount - 1; $i++) {
            if (Format::tryFrom($parts[$i])) {
                $format = $parts[$i];

                $list[$format] = [];

                if ($i < $partsCount - 1) {
                    foreach (self::parseQualityString($parts[$i + 1]) as $dpr => $quality) {
                        $list[$format][$dpr] = $quality;
                    }

                    $i++;
                    continue;
                }

                throw new \ValueError(sprintf("Quality value missing: %s", $format));
            }

            $format = self::ALL;

            foreach (self::parseQualityString($parts[$i]) as $dpr => $quality) {
                $list[$format][$dpr] = $quality;
            }
        }

        return $list;
    }

    protected static function parseQualityString(string $string): \Generator
    {
        foreach (explode(';', $string) as $part) {
            if ('' === $part) {
                continue;
            }

            if (!preg_match('/^(?:(?<dpr>[1-9]\d*)x)?(?<quality>[1-9]\d*)$/', $part, $matches)) {
                throw new \ValueError("Invalid quality value: $part");
            }

            $dpr = $matches['dpr'] ?: self::ALL;
            $quality = (int)$matches['quality'];

            yield $dpr => $quality;
        }
    }
}
