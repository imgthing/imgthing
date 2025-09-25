<?php

namespace App\Exception;

class HttpException extends \Exception
{
    public function __construct(string $message, int $code, ?\Throwable $previous = null)
    {
        \assert($code >= 100 && $code < 600);
        parent::__construct($message, $code, $previous);
    }
}
