<?php

namespace App\Support\Configuration;

final readonly class ImpactAnalysisResult
{
    /**
     * @param  list<array<string, mixed>>  $blockers
     * @param  list<array<string, mixed>>  $warnings
     * @param  list<array<string, mixed>>  $informationalImpacts
     */
    public function __construct(
        public array $blockers,
        public array $warnings,
        public array $informationalImpacts,
    ) {}

    public function isBlocked(): bool
    {
        return $this->blockers !== [];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'blocked' => $this->isBlocked(),
            'blockers' => $this->blockers,
            'warnings' => $this->warnings,
            'informational_impacts' => $this->informationalImpacts,
        ];
    }
}
