<?php

namespace App\Support\Configuration;

final readonly class ConfigurableModuleDefinition
{
    public function __construct(
        public string $key,
        public string $singularLabel,
        public string $pluralLabel,
        public string $description,
        public bool $isCore,
        public bool $isSystemDefined,
        public bool $isOperational,
        public bool $supportsCustomFields,
        public bool $supportsLayouts,
        public bool $supportsListViews,
        public bool $searchable,
        public string $primaryDisplayFieldKey,
        public string $ownershipPolicy,
        public string $auditPolicy,
        public string $softDeletePolicy,
        public string $sourcePhase,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toAttributes(): array
    {
        return [
            'key' => $this->key,
            'singular_label' => $this->singularLabel,
            'plural_label' => $this->pluralLabel,
            'description' => $this->description,
            'status' => 'active',
            'is_core' => $this->isCore,
            'is_system_defined' => $this->isSystemDefined,
            'is_operational' => $this->isOperational,
            'supports_custom_fields' => $this->supportsCustomFields,
            'supports_layouts' => $this->supportsLayouts,
            'supports_list_views' => $this->supportsListViews,
            'searchable' => $this->searchable,
            'primary_display_field_key' => $this->primaryDisplayFieldKey,
            'ownership_policy' => $this->ownershipPolicy,
            'audit_policy' => $this->auditPolicy,
            'soft_delete_policy' => $this->softDeletePolicy,
            'source_phase' => $this->sourcePhase,
        ];
    }
}
