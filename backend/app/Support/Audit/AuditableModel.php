<?php

namespace App\Support\Audit;

use Illuminate\Database\Eloquent\Model;

trait AuditableModel
{
    /**
     * @return array<string, mixed>
     */
    public function auditSnapshot(): array
    {
        /** @var Model $this */
        return $this->attributesToArray();
    }

    public function auditEntityType(): string
    {
        return class_basename($this);
    }

    public function auditEntityId(): ?string
    {
        /** @var Model $this */
        $key = $this->getKey();

        return $key === null ? null : (string) $key;
    }
}
