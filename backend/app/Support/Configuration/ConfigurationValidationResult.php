<?php

namespace App\Support\Configuration;

final readonly class ConfigurationValidationResult
{
    /**
     * @param  list<array<string, mixed>>  $blockers
     * @param  list<array<string, mixed>>  $warnings
     * @param  list<array<string, mixed>>  $informational
     */
    public function __construct(
        public bool $valid,
        public array $blockers,
        public array $warnings,
        public array $informational,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'valid' => $this->valid,
            'blockers' => $this->blockers,
            'warnings' => $this->warnings,
            'informational' => $this->informational,
        ];
    }
}
