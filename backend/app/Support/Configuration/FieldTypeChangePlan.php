<?php

namespace App\Support\Configuration;

final readonly class FieldTypeChangePlan
{
    /**
     * @param  list<string>  $blockers
     * @param  list<string>  $warnings
     * @param  list<string>  $preChecks
     * @param  list<string>  $migrationRequirements
     * @param  list<string>  $rollbackRequirements
     */
    public function __construct(
        public string $fromType,
        public string $toType,
        public string $classification,
        public bool $canApplyDirectly,
        public bool $requiresImpactAnalysis,
        public bool $requiresDataMigration,
        public bool $isDestructive,
        public array $blockers,
        public array $warnings,
        public array $preChecks,
        public array $migrationRequirements,
        public array $rollbackRequirements,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'from_type' => $this->fromType,
            'to_type' => $this->toType,
            'classification' => $this->classification,
            'can_apply_directly' => $this->canApplyDirectly,
            'requires_impact_analysis' => $this->requiresImpactAnalysis,
            'requires_data_migration' => $this->requiresDataMigration,
            'is_destructive' => $this->isDestructive,
            'blockers' => $this->blockers,
            'warnings' => $this->warnings,
            'pre_checks' => $this->preChecks,
            'migration_requirements' => $this->migrationRequirements,
            'rollback_requirements' => $this->rollbackRequirements,
        ];
    }
}
