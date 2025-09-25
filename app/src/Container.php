<?php

declare(strict_types=1);

namespace App;

final class Container
{
    protected array $aliases = [];
    protected array $storage = [];

    public function __construct()
    {
        $this->add($this);
    }

    public function alias(string $alias, string $class): Container
    {
        $this->aliases[$alias] = $class;

        return $this;
    }

    /**
     * @template T of object
     * @param class-string<T> $class
     * @return T
     */
    public function get(string $class): object
    {
        return $this->storage[$class] ??= $this->initialize($class);
    }

    public function add(object $object): Container
    {
        $this->set($object::class, $object);

        return $this;
    }

    public function set(string $key, mixed $value): Container
    {
        $this->storage[$key] = $value;

        return $this;
    }

    /**
     * @template T of object
     * @param class-string<T> $class
     * @return T
     */
    public function initialize(string $class): object
    {
        $reflection = new \ReflectionClass($this->aliases[$class] ?? $class);

        if (!$constructor = $reflection->getConstructor()) {
            return $reflection->newInstanceWithoutConstructor();
        }

        $reflectionParameters = $constructor->getParameters();

        foreach ($reflectionParameters as $reflectionParameter) {
            $type = $reflectionParameter->getType();

            if ($type === null) {
                throw new \RuntimeException();
            }

            if ($type instanceof \ReflectionUnionType) {
                throw new \RuntimeException();
            }

            if ($type->isBuiltin()) {
                throw new \RuntimeException();
            }

            if ($reflectionParameter->isOptional()) {
                $arg = $reflectionParameter->isDefaultValueAvailable()
                    ? $reflectionParameter->getDefaultValue()
                    : throw new \RuntimeException();
            } else {
                $arg = $reflectionParameter->getAttributes(\App\Single::class)
                    ? $this->initialize($type->getName())
                    : $this->get($type->getName());
            }

            $args[$reflectionParameter->getName()] = $arg;
        }

        return $reflection->newInstance(...$args ?? []);
    }
}
