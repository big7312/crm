<?php

namespace App\Support\Configuration;

final class ExpressionOperator
{
    public const EQUALS = 'equals';

    public const NOT_EQUALS = 'not_equals';

    public const GREATER_THAN = 'greater_than';

    public const GREATER_THAN_OR_EQUAL = 'greater_than_or_equal';

    public const LESS_THAN = 'less_than';

    public const LESS_THAN_OR_EQUAL = 'less_than_or_equal';

    public const CONTAINS = 'contains';

    public const STARTS_WITH = 'starts_with';

    public const IN = 'in';

    public const NOT_IN = 'not_in';

    public const IS_NULL = 'is_null';

    public const IS_NOT_NULL = 'is_not_null';

    public const BEFORE = 'before';

    public const AFTER = 'after';

    public const ON_OR_BEFORE = 'on_or_before';

    public const ON_OR_AFTER = 'on_or_after';
}
