<?php

namespace App\Router;

use App\Data\RequestDto;
use App\Router\Resolver\InfoOptionsResolver;
use App\Router\Resolver\TransformOptionsResolver;
use App\Router\Resolver\SourceResolver;

readonly class Resolver
{
    public function __construct(
        private TransformOptionsResolver $transformOptionsResolver,
        private InfoOptionsResolver $infoOptionsResolver,
        private SourceResolver $sourceResolver,
    ) {}

    public function resolve(array $matches): RequestDto
    {
        return new RequestDto(
            $this->transformOptionsResolver->resolve($matches['transform'], $matches['tail']),
            $this->infoOptionsResolver->resolve($matches['info']),
            $this->sourceResolver->resolve($matches['source']),
        );
    }
}
