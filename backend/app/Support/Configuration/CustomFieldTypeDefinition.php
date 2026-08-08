<?php

namespace App\Support\Configuration;

final readonly class CustomFieldTypeDefinition
{
    public function __construct(
        public string $type,
        public string $label,
        public bool $supportsOptions,
        public bool $supportsDefaultValue,
        public bool $searchableByDefault,
        public bool $filterableByDefault,
        public bool $sortableByDefault,
    ) {}
}
