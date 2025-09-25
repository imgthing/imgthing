<?php

namespace App;

class Response extends \Workerman\Protocols\Http\Response
{
    public function __construct(int $status = 200, array $headers = [], string $body = '')
    {
        parent::__construct($status, $headers, $body);

        $this->headers['Server'] = 'imgthing';
    }

    public static function initMimeTypeMap(): void
    {
        foreach (\App\Definition\Format::cases() as $format) {
            static::$mimeTypeMap[$format->value] = $format->getMimeType();
        }
    }
}

Response::initMimeTypeMap();
