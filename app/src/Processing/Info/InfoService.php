<?php

namespace App\Processing\Info;

use App\Processing\ImageContainer;
use App\Processing\Shrinker;
use App\Settings;
use App\Settings\FormatsSettings;
use App\Unit\File;
use Jcupitt\Vips;

use function App\drop;

class InfoService
{
    protected FormatsSettings $formatsSettings;

    public function __construct(
        private Shrinker $shrinker,
        Settings $settings,
    ) {
        $this->formatsSettings = $settings->formats;
    }

    /**
     * @throws Vips\Exception
     */
    public function getInfo(File $source, InfoOptions $options): array
    {
        $context = new Context(ImageContainer::from($source), $options, $this->shrinker);

        $result = [];

        foreach ($options as $option) {
            if ($option instanceof ActionInterface) {
                $generator = $option($context);

                foreach ($generator as $key => $value) {
                    $result[$key] = $value;
                }
            }
        }

        return $result;
    }

}
