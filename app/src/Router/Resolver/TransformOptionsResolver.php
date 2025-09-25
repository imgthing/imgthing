<?php

declare(strict_types=1);

namespace App\Router\Resolver;

use App\Exception\HttpException;
use App\Processing\Transform\TransformOptions;
use App\Settings;

readonly class TransformOptionsResolver extends AbstractOptionsResolver
{
    public function __construct(Settings $settings)
    {
        parent::__construct($settings);
    }

    /**
     * @throws HttpException
     */
    public function resolve(?string $options, ?string $tail): ?TransformOptions
    {
        if (null === $options && null === $tail) {
            return null;
        }

        $generators = [
            $this->resolveOptions($options),
            $this->resolveTail($tail),
        ];

        return array_reduce($generators, function (?TransformOptions $resolved, \Generator $generator) {
            if (!$generator->valid()) {
                return $resolved;
            }

            $resolved ??= new TransformOptions();

            foreach ($generator as $option => $args) {
                $resolved->apply($option, $args);
            }

            return $resolved;
        });
    }

    /**
     * @throws HttpException
     */
    protected function resolveTail(?string $tail): \Generator
    {
        if (!$tail) {
            return;
        }

        $pattern = "/^(?:(?:@(?<dpr>[1-9]\d*)x)?(?:\.(?<format>[a-z]+)?)?|@(?<format>\g<format>))?$/J";

        if (!preg_match($pattern, $tail, $matches, PREG_UNMATCHED_AS_NULL)) {
            throw new HttpException('Bad tail', 404);
        }

        if (null !== $dpr = $matches['dpr']) {
            yield 'dpr' => [$dpr];
        }

        if (null !== $format = $matches['format']) {
            yield 'format' => [$format];
        }
    }
}
