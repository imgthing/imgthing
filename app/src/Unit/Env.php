<?php

namespace App\Unit;

use App\Definition\LogLevel;
use App\Parser\Options;

readonly class Env extends Option
{
    public function bin(): string
    {
        return pack("H*", $this->value);
    }

    public function presets(): array
    {
        try {
            $presets = [];

            foreach (explode(',', $this->value) as $preset) {
                $parts = explode('=', trim($preset), 2);

                if (count($parts) === 2) {
                    $presetName = array_shift($parts);
                } else {
                    $presetName = 'default';
                }

                if ($parts[0]) {
                    $presets[$presetName] = iterator_to_array(Options::parse($parts[0]));
                }
            }

            return $presets;
        } catch (\ValueError) {
            throw $this->createException();
        }
    }

    public function replacements(): array
    {
        if (!$this->value) {
            return [];
        }

        $replacements = [];

        foreach (explode(';', $this->value) as $replacement) {
            $parts = explode('=', $replacement, 2);

            $from = str_replace('\*', '([^\/]*)', preg_quote(trim($parts[0]), '/'));
            $to = trim($parts[1] ?? '');

            $replacements[] = [$from, $to];
        }

        return $replacements;
    }

    public function logLevel(): LogLevel
    {
        try {
            return LogLevel::from($this->value);
        } catch (\ValueError) {
            throw $this->createException();
        }
    }
}
