<?php

declare(strict_types=1);

namespace App\Settings;

use App\Definition\Format;
use App\Settings\Format\AvifSettings;
use App\Settings\Format\JpegSettings;
use App\Settings\Format\JxlSettings;
use App\Settings\Format\PngSettings;
use App\Settings\Format\WebpSettings;
use Jcupitt\Vips;

use function App\env;

readonly class FormatsSettings
{
    public array $quality;

    public function __construct(
        public PngSettings $png = new PngSettings,
        public JpegSettings $jpeg = new JpegSettings,
        public JxlSettings $jxl = new JxlSettings,
        public WebpSettings $webp = new WebpSettings,
        public AvifSettings $avif = new AvifSettings,
    ) {
        $this->quality = env('IMGTHING_QUALITY')->quality();
    }

    public function getFormatOptions(Format $format): array
    {
        return match ($format) {
            Format::PNG => [
                'interlace' => $this->png->interlaced,
                'filter' => $this->png->quantize ? Vips\ForeignPngFilter::NONE : Vips\ForeignPngFilter::ALL,
                'palette' => $this->png->quantize,
                'effort' => $this->png->effort,
            ],
            Format::JPG, Format::JPEG => [
                'optimize_coding' => true,
                'interlace' => $this->jpeg->progressive,
                'subsample_mode' => $this->jpeg->subsampleMode->value,
            ],
            Format::JXL => [
                'lossless' => $this->jxl->lossless,
            ],
            Format::WebP => [
                'lossless' => $this->webp->lossless,
                'near_lossless' => $this->webp->nearLossless,
                'smart_subsample' => $this->webp->smartSubsample,
                'effort' => $this->webp->effort,
            ],
            Format::AVIF, Format::HEIC => [
                'lossless' => false,
                'effort' => $this->avif->effort,
                'subsample_mode' => $this->avif->subsampleMode->value,
            ],
            default => throw new \RuntimeException('Unsupported format for saving')
        };
    }
}
