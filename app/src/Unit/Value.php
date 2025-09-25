<?php

namespace App\Unit;

use App\Exception\ValueException;

readonly class Value
{
    public function __construct(
        public string $name,
        public string $value,
    ) {}

    protected function createException(): ValueException
    {
        return new ValueException(sprintf("Invalid value for \"%s\": %s", $this->name, $this->value));
    }

    /**
     * @throws \ValueError
     */
    public function bool(): bool
    {
        if (null === $result = filter_var($this->value, FILTER_VALIDATE_BOOL, ['flags' => FILTER_NULL_ON_FAILURE])) {
            throw $this->createException();
        }

        return $result;
    }

    /**
     * @throws \ValueError
     */
    public function int(?int $min = null, ?int $max = null): int
    {
        $options =
            (null === $max ? [] : ['max_range' => $max]) +
            (null === $min ? [] : ['min_range' => $min]);

        if (false === $result = filter_var($this->value, FILTER_VALIDATE_INT, ['options' => $options])) {
            throw $this->createException();
        }

        return $result;
    }

    /**
     * @throws \ValueError
     */
    public function float(?int $min = null, ?int $max = null): float
    {
        $options =
            (null === $max ? [] : ['max_range' => $max]) +
            (null === $min ? [] : ['min_range' => $min]);

        if (false === $result = filter_var($this->value, FILTER_VALIDATE_FLOAT, ['options' => $options])) {
            throw $this->createException();
        }

        return $result;
    }

    /**
     * @throws \ValueError
     */
    public function percent(): float
    {
        try {
            $percent = $this->int(0, 100);
        } catch (\ValueError) {
            throw $this->createException();
        }

        return $percent / 100;
    }

    /**
     * @throws \ValueError
     */
    public function decode(): string
    {
        if ('' === $this->value) {
            return '';
        }

        $encoded = strtr($this->value, '-_', '+/') . str_repeat("=", -strlen($this->value) & 3);
        $decoded = base64_decode($encoded);

        return $decoded ?: throw $this->createException();
    }

    /**
     * @return non-empty-list<int>
     * @throws \ValueError
     */
    public function hex(): array
    {
        if (!preg_match('/^(?:[[:xdigit:]]{3}|[[:xdigit:]]{6})$/', $this->value)) {
            throw $this->createException();
        }

        $channels = match (strlen($this->value)) {
            3 => [
                str_repeat($this->value[0], 2),
                str_repeat($this->value[1], 2),
                str_repeat($this->value[2], 2),
            ],
            default => str_split($this->value, 2),
        };

        return array_map('hexdec', $channels);
    }
}
