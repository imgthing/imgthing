<?php

declare(strict_types=1);

namespace App\Router;

use App\Data\RequestDto;
use App\Exception\HttpException;

final readonly class Router
{
    public function __construct(
        private Resolver $resolver,
    ) {}

    /**
     * @throws HttpException
     */
    public function resolve(string $path): RequestDto
    {
        $pathPattern = <<<'REGEXP'
            /^
            (?>(?<transform>\/(?:(?!plain\/|info\/)[\w:;.=-]+\/)*))
            (?>(?:info(?<info>\/(?:(?!plain\/)[\w:-]+\/)*))?)
            (?>(?<source>plain\/[^@]+|[\w-]+))
            (?<tail>.+)?
            $/x
            REGEXP;

        if (!preg_match($pathPattern, $path, $matches, PREG_UNMATCHED_AS_NULL)) {
            throw new HttpException('Page not found', 404);
        }

        return $this->resolver->resolve($matches);
    }
}
