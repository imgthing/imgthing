<?php

declare(strict_types=1);

namespace App\Router\Resolver;

use App\Settings;
use App\Settings\SourceSettings;

use function App\base64_decode_strict;

class SourceResolver
{
    protected SourceSettings $sourceSettings;

    public function __construct(
        Settings $settings,
    ) {
        $this->sourceSettings = $settings->source;
    }

    public function resolve(string $raw): string
    {
        return array_reduce([
            [$this, 'decode'],
            [$this, 'normalizeScheme'],
            [$this, 'applyReplacements'],
            [$this, 'applyBaseScheme'],
        ], static fn(string $source, callable $action) => $action($source), $raw);
    }

    protected function decode(string $source): string
    {
        $parts = explode('/', $source, 2);

        if (count($parts) === 1) {
            return base64_decode_strict($parts[0]);
        }

        return match ($parts[0]) {
            'plain' => urldecode($parts[1]),
            default => throw new \ValueError(),
        };
    }

    private function normalizeScheme(string $source): string
    {
        return preg_replace('/^(\w+):\/+/', '$1://', $source, 1);
    }

    protected function applyReplacements(string $source): string
    {
        foreach ($this->sourceSettings->replacements as [$from, $to]) {
            $source = preg_replace("/^$from/", $to, $source);
        }

        return $source;
    }

    protected function applyBaseScheme(string $source): string
    {
        if (preg_match('/^\w+:\/\//', $source)) {
            return $source;
        }

        return $this->sourceSettings->baseScheme . $source;
    }
}
