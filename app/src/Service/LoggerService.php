<?php

namespace App\Service;

use App\Definition\LogLevel;
use App\Settings;
use Monolog\Formatter\LineFormatter;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;

class LoggerService
{
    private Logger $logger;

    public function __construct(
        Settings $settings,
    ) {
        $logger = new Logger('imgthing');

        $format = "[%datetime%] %level_name% %message% %context%\n";

        $formatter = new LineFormatter($format, 'Y-m-d H:i:s', true, true);

        $stdoutHandler = new StreamHandler('php://stdout', $settings->logLevel->getCode());
        $stdoutHandler->setFormatter($formatter);

        $logger->pushHandler($stdoutHandler);

        $this->logger = $logger;
    }

    protected function log(LogLevel $level, string $message, array $context = []): void
    {
        $this->logger->log($level->getCode(), $message, $context);
    }

    public function debug(\Stringable|string $message, array $context = []): void
    {
        $this->log(LogLevel::debug, $message, $context);
    }

    public function info(\Stringable|string $message, array $context = []): void
    {
        $this->log(LogLevel::info, $message, $context);
    }

    public function warning(\Stringable|string $message, array $context = []): void
    {
        $this->log(LogLevel::warning, $message, $context);
    }

    public function error(\Stringable|string $message, array $context = []): void
    {
        $this->log(LogLevel::error, $message, $context);
    }
}
