<?php

declare(strict_types=1);

namespace App;

use App\Exception\OptionException;
use App\Unit\Env;
use App\Unit\Option;
use App\Unit\Value;

function env(string $name): Env
{
    $env = getenv($name);

    if ($env === false) {
        $env = $_ENV[$name] ?? null;
    }

    return new Env($name, (string)$env);
}

function value(string $name, string $value): Value
{
    return new Value($name, $value);
}

function option(string $name, ?string $value, ?string $default = null): Option
{
    if ('' === $value || null === $value) {
        $value = $default;
    }

    return null === $value
        ? throw new OptionException(sprintf('Too few arguments: %s is missing', $name))
        : new Option($name, $value);
}

function base64_decode_strict(string $string): string
{
    if ('' === $string) {
        return '';
    }

    $encoded = strtr($string, '-_', '+/') . str_repeat("=", -strlen($string) & 3);
    $decoded = base64_decode($encoded);

    if (false === $decoded) {
        throw new \ValueError('Wrong input encoding');
    }

    if (!mb_check_encoding($decoded, 'UTF-8')) {
        throw new \ValueError('Wrong output encoding');
    }

    return $decoded;
}

function drop(float $value): int
{
    return (int)round($value, 1);
}
