<?php

declare(strict_types=1);

namespace App\Definition;

use Jcupitt\Vips;

enum GravityType: string
{
    case north = 'no';
    case south = 'so';
    case east = 'ea';
    case west = 'we';
    case northEast = 'noea';
    case northWest = 'nowe';
    case southEast = 'soea';
    case southWest = 'sowe';
    case center = 'ce';
    case smart = 'sm';
    case focusPoint = 'fp';

    public function getAlign(): string
    {
        return match ($this) {
            self::east, self::northEast, self::southEast => Vips\Align::HIGH,
            self::west, self::northWest, self::southWest => Vips\Align::LOW,
            default => Vips\Align::CENTRE,
        };
    }
}
