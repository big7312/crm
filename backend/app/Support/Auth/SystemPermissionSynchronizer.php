<?php

namespace App\Support\Auth;

use App\Models\Permission;

class SystemPermissionSynchronizer
{
    public function sync(): void
    {
        foreach (PermissionCatalog::definitions() as $definition) {
            Permission::query()->updateOrCreate(
                ['key' => $definition->key],
                $definition->toAttributes(),
            );
        }
    }
}
