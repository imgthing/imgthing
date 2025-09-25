<?php

namespace App\Processing\Transform;

use App\Definition\Format;
use App\Processing\ImageContainer;
use App\Processing\Shrinker;
use App\Processing\Transform\Option\Output;
use App\Service\FilesystemService;
use App\Settings;
use App\Settings\FormatsSettings;
use App\Unit\File;
use Jcupitt\Vips;

use function App\drop;

class TransformService
{
    protected FormatsSettings $formatsSettings;

    public function __construct(
        private Shrinker $shrinker,
        private FilesystemService $filesystemService,
        Settings $settings,
    ) {
        $this->formatsSettings = $settings->formats;
    }

    protected function shrink(File $source, Context $context): void
    {
        $originalFrame = $context->workingFrame;
        $targetFrame = $context->targetFrame;

        if ($originalFrame->equals($targetFrame)) {
            return;
        }

        $shrinkScale = $originalFrame->getMinScaleDiff($targetFrame);

        $shrunk = $this->shrinker->shrink($source, $context->imageContainer->loader, $shrinkScale);

        if (null === $shrunk) {
            return;
        }

        $context->replaceImageContainer($shrunk);
    }

    /**
     * @throws Vips\Exception
     */
    public function transform(File $source, TransformOptions $options): File
    {
        $context = new Context(ImageContainer::from($source), $options);

        foreach ($options as $option) {
            if ($option instanceof PrepareInterface) {
                $option->prepare($context);
            }
        }

        $this->shrink($source, $context);

        foreach ($options as $option) {
            if ($option instanceof ActionInterface) {
                $option($context);
            }
        }

        return $this->saveImage($context);
    }

    protected function getFormatQuality(Format $format, Output $options): ?int
    {
        if (!$format->supportsQuality()) {
            return null;
        }

        if (null !== $options->quality) {
            return $options->quality;
        }

        $qualityOptions = array_merge($this->formatsSettings->quality, $options->qualitySettings);

        $ext = $format->value;
        $dpr = $options->dpr;

        return $qualityOptions[$ext][$dpr]
            ?? $qualityOptions[$ext]['*']
            ?? $qualityOptions['*'][$dpr]
            ?? $qualityOptions['*']['*']
            ?? 100;
    }

    protected function saveImage(Context $context): File
    {
        $format = $context->options->output->format;
        $quality = $this->getFormatQuality($format, $context->options->output);

        $options = $this->formatsSettings->getFormatOptions($format);
        $options['keep'] = Vips\ForeignKeep::NONE;

        if (null !== $quality) {
            $options['Q'] = $quality;
        }

        $filename = $this->filesystemService->tmp($format);

        $target = Vips\Target::newToFile($filename);

        $context->image->writeToTarget($target, ".$format->value", $options);

        return File::from($filename);
    }
}
