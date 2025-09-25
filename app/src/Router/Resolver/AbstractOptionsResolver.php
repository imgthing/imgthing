<?php

declare(strict_types=1);

namespace App\Router\Resolver;

use App\Settings;

readonly abstract class AbstractOptionsResolver
{
    public function __construct(
        private Settings $settings,
    ) {}

    protected function resolveOptions(?string $value): \Generator
    {
        if ($default = $this->settings->presets['default'] ?? []) {
            yield from $default;
        }

        foreach ($this->parse($value) as $name => $args) {
            if (null !== $preset = $this->settings->presets[$name] ?? null) {
                yield from $preset;
            } else {
                yield $name => $args;
            }
        }
    }

    protected function parse(?string $string): \Generator
    {
        if (null === $string) {
            return;
        }

        if (!$sanitized = trim($string, '/')) {
            return;
        }

        $parts = explode('/', $sanitized);

        foreach ($parts as $option) {
            $args = explode(':', trim($option));

            $name = array_shift($args);

            yield $name => $args;
        }
    }
}
