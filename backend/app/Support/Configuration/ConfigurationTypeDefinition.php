<?php

namespace App\Support\Configuration;

final readonly class ConfigurationTypeDefinition
{
    /**
     * @param  array<string, string>  $operationPermissions
     */
    public function __construct(
        public string $type,
        public string $label,
        public string $classification,
        public string $schemaValidator,
        public string $dependencyExtractor,
        public string $publishHandler,
        public string $cacheNamespace,
        public array $operationPermissions,
        public bool $supportsRuntimeSnapshot,
    ) {}

    public function permissionFor(string $operation): string
    {
        return $this->operationPermissions[$operation]
            ?? throw UnsupportedConfigurationOperationException::forOperation($this->type, $operation);
    }

    /**
     * @return list<string>
     */
    public function supportedOperations(): array
    {
        return array_keys($this->operationPermissions);
    }
}
