<?php

namespace App\Support\Audit;

final class AuditAction
{
    public const CREATED = 'created';

    public const UPDATED = 'updated';

    public const DELETED = 'deleted';

    public const ARCHIVED = 'archived';

    public const RESTORED = 'restored';

    public const EXPORTED = 'exported';

    public const CONFIGURED = 'configured';

    public const PERMISSION_CHANGED = 'permission_changed';
}
