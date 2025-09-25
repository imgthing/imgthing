<?php

namespace App\Definition;

use ValueError;

enum Format: string
{
    case JPG = 'jpg';
    case JPEG = 'jpeg';
    case JXL = 'jxl';
    case PNG = 'png';
    case PDF = 'pdf';
    case WebP = 'webp';
    case AVIF = 'avif';
    case HEIC = 'heic';

    public function getMimeType(): string
    {
        return match ($this) {
            self::PDF => 'application/pdf',
            self::JPEG, self::JPG => 'image/jpeg',
            default => "image/$this->value"
        };
    }

    public static function tryFromMime(string $mimeType): ?self
    {
        return match ($mimeType) {
            'application/pdf' => self::PDF,
            'image/jpeg' => self::JPEG,
            'image/jxl', 'image/x-jxl' => self::JXL,
            'image/png' => self::PNG,
            'image/webp' => self::WebP,
            'image/avif' => self::AVIF,
            'image/heic' => self::HEIC,
            default => null
        };
    }

    public static function fromMime(string $mimeType): self
    {
        return self::tryFromMime($mimeType) ?: throw new ValueError();
    }

    public function supportsAlpha(): bool
    {
        return match ($this) {
            self::JPEG, self::JPG => false,
            default => true
        };
    }

    public function supportsQuality(): bool
    {
        return true;
    }
}
