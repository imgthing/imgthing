<?php

namespace App\Definition;

enum LogLevel: string
{
    case debug = 'debug';
    case info = 'info';
    case warning = 'warn';
    case error = 'error';

    public function getCode(): int
    {
        return match ($this) {
            self::debug => 100,
            self::info => 200,
            self::warning => 300,
            self::error => 400,
        };
    }
}
