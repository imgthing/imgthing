<?php

namespace App\Unit;

use App\Definition\Format;

readonly class File implements \Stringable
{
    public function __construct(
        public Format $format,
        public int $size,
        public string $filename,
    ) {}

    public function __toString(): string
    {
        return $this->filename;
    }

    public static function from(string $filename): self
    {
        if (!file_exists($filename)) {
            throw new \RuntimeException(sprintf('File does not exists: %s', $filename));
        }

        $size = filesize($filename);
        $mime = mime_content_type($filename);

        if ($mime) {
            try {
                $format = Format::fromMime($mime);
            } catch (\ValueError) {
                throw new \ValueError(sprintf('Unsupported MIME: %s', $mime));
            }
        } else {
            $extension = pathinfo($filename, PATHINFO_EXTENSION);

            if (!$extension) {
                $format = null;
            } else {
                try {
                    $format = Format::from(strtolower($extension));
                } catch (\ValueError) {
                    throw new \ValueError(sprintf('Unsupported extension: %s', $extension));
                }
            }
        }

        return new self($format, $size, $filename);
    }
}
