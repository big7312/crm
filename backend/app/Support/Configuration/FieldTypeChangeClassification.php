<?php

namespace App\Support\Configuration;

final class FieldTypeChangeClassification
{
    public const NO_CHANGE = 'no_change';

    public const NON_BREAKING = 'non_breaking';

    public const POTENTIALLY_BREAKING = 'potentially_breaking';

    public const DATA_MIGRATION_REQUIRED = 'data_migration_required';

    public const DESTRUCTIVE = 'destructive';

    public const FORBIDDEN_DIRECT_CHANGE = 'forbidden_direct_change';
}
