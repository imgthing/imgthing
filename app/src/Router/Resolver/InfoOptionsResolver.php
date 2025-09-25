<?php

declare(strict_types=1);

namespace App\Router\Resolver;

use App\Processing\Info\InfoOptions;

readonly class InfoOptionsResolver extends AbstractOptionsResolver
{
    public function resolve(?string $options): ?InfoOptions
    {
        if (null === $options) {
            return null;
        }

        $preferences = new InfoOptions();

        $generator = $this->resolveOptions($options);

        foreach ($generator as $option => $args) {
            $preferences->apply($option, $args);
        }

        return $preferences;
    }
}
