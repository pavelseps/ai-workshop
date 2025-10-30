<?php

namespace App\DTO;

class FilterDefinition
{
    public function __construct(
        public string $type,
        public ?string $field = null,
        public ?string $param = null,
        public ?string $paramFrom = null,
        public ?string $paramTo = null,
        public ?array $fields = null,
    ) {}

    public static function like(string $param, ?string $field = null): self
    {
        return new self('like', $field ?? $param, $param);
    }

    public static function equals(string $param, ?string $field = null): self
    {
        return new self('equals', $field ?? $param, $param);
    }

    public static function range(string $field, string $paramFrom, string $paramTo): self
    {
        return new self('range', $field, null, $paramFrom, $paramTo);
    }

    public static function dateRange(string $field, string $paramFrom, string $paramTo): self
    {
        return new self('date_range', $field, null, $paramFrom, $paramTo);
    }

    public static function globalLike(array $fields, string $param = 'q'): self
    {
        $instance = new self('global_like', null, $param);
        $instance->fields = $fields;
        return $instance;
    }
}


