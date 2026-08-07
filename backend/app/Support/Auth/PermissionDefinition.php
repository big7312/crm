<?php

namespace App\Support\Auth;

final readonly class PermissionDefinition
{
    public function __construct(
        public string $key,
        public string $name,
        public string $description,
        public string $category,
        public bool $isPlatformProtected,
        public bool $isTenantAssignable,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toAttributes(): array
    {
        return [
            'key' => $this->key,
            'name' => $this->name,
            'description' => $this->description,
            'category' => $this->category,
            'is_platform_protected' => $this->isPlatformProtected,
            'is_tenant_assignable' => $this->isTenantAssignable,
        ];
    }
}
