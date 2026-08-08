<?php

namespace App\Support\Configuration;

final class FieldTypeCompatibilityMatrix
{
    public static function plan(string $fromType, string $toType): FieldTypeChangePlan
    {
        CustomFieldTypeRegistry::get($fromType);
        CustomFieldTypeRegistry::get($toType);

        if ($fromType === $toType) {
            return new FieldTypeChangePlan(
                $fromType,
                $toType,
                FieldTypeChangeClassification::NO_CHANGE,
                true,
                false,
                false,
                false,
                [],
                [],
                [],
                [],
                [],
            );
        }

        if (self::isNonBreaking($fromType, $toType)) {
            return new FieldTypeChangePlan(
                $fromType,
                $toType,
                FieldTypeChangeClassification::NON_BREAKING,
                true,
                false,
                false,
                false,
                [],
                ["Field type change [{$fromType} -> {$toType}] is widening and can be applied without data migration."],
                [],
                [],
                [],
            );
        }

        if (self::isPotentiallyBreaking($fromType, $toType)) {
            return new FieldTypeChangePlan(
                $fromType,
                $toType,
                FieldTypeChangeClassification::POTENTIALLY_BREAKING,
                false,
                true,
                false,
                false,
                [],
                ["Field type change [{$fromType} -> {$toType}] may affect filters, validation rules, layouts or reports."],
                [
                    'Run dependency impact analysis before publish.',
                    'Verify validation rules and list filters that reference this field.',
                ],
                [],
                ['Use forward-fix metadata publish if dependent configuration must be restored.'],
            );
        }

        if (self::requiresDataMigration($fromType, $toType)) {
            return new FieldTypeChangePlan(
                $fromType,
                $toType,
                FieldTypeChangeClassification::DATA_MIGRATION_REQUIRED,
                false,
                true,
                true,
                false,
                ['Direct field type change is blocked until a migration plan is attached.'],
                ["Field type change [{$fromType} -> {$toType}] requires validating existing values."],
                [
                    'Count affected records when runtime value storage exists.',
                    'Validate all existing values against the target field type.',
                    'Prepare a mapping or coercion strategy.',
                ],
                [
                    'Persist migration mapping.',
                    'Run migration in a tenant-aware background job when records exist.',
                    'Record partial failure handling and retry policy.',
                ],
                ['Rollback requires the original value representation or a forward-fix plan.'],
            );
        }

        if (self::isDestructive($fromType, $toType)) {
            return new FieldTypeChangePlan(
                $fromType,
                $toType,
                FieldTypeChangeClassification::DESTRUCTIVE,
                false,
                true,
                true,
                true,
                ['Destructive field type change cannot be published without explicit migration and stakeholder approval.'],
                ["Field type change [{$fromType} -> {$toType}] may discard information."],
                [
                    'Count affected records when runtime value storage exists.',
                    'Identify values that cannot be represented by the target type.',
                    'Produce impact analysis with blockers for data loss risk.',
                ],
                [
                    'Require explicit mapping for values that would be lost.',
                    'Archive or replace dependent metadata before publish.',
                ],
                ['Rollback is not guaranteed after destructive conversion; prefer forward-fix.'],
            );
        }

        return new FieldTypeChangePlan(
            $fromType,
            $toType,
            FieldTypeChangeClassification::FORBIDDEN_DIRECT_CHANGE,
            false,
            true,
            true,
            true,
            ["Field type change [{$fromType} -> {$toType}] is not supported as a direct metadata change."],
            [],
            [
                'Design a domain-owned migration path before publish.',
                'Validate dependencies and historical reporting requirements.',
            ],
            [],
            ['Use a replacement field and deprecate the original field when no safe conversion exists.'],
        );
    }

    private static function isNonBreaking(string $fromType, string $toType): bool
    {
        return in_array([$fromType, $toType], [
            [CustomFieldType::INTEGER, CustomFieldType::DECIMAL],
            [CustomFieldType::INTEGER, CustomFieldType::CURRENCY],
            [CustomFieldType::INTEGER, CustomFieldType::PERCENTAGE],
            [CustomFieldType::DECIMAL, CustomFieldType::CURRENCY],
            [CustomFieldType::DATE, CustomFieldType::DATETIME],
            [CustomFieldType::TEXT, CustomFieldType::LONG_TEXT],
            [CustomFieldType::EMAIL, CustomFieldType::TEXT],
            [CustomFieldType::PHONE, CustomFieldType::TEXT],
            [CustomFieldType::URL, CustomFieldType::TEXT],
        ], true);
    }

    private static function isPotentiallyBreaking(string $fromType, string $toType): bool
    {
        return in_array([$fromType, $toType], [
            [CustomFieldType::PICKLIST, CustomFieldType::TEXT],
            [CustomFieldType::PICKLIST, CustomFieldType::LONG_TEXT],
            [CustomFieldType::MULTI_SELECT, CustomFieldType::LONG_TEXT],
            [CustomFieldType::BOOLEAN, CustomFieldType::TEXT],
            [CustomFieldType::DATE, CustomFieldType::TEXT],
            [CustomFieldType::DATETIME, CustomFieldType::TEXT],
        ], true);
    }

    private static function requiresDataMigration(string $fromType, string $toType): bool
    {
        return in_array([$fromType, $toType], [
            [CustomFieldType::TEXT, CustomFieldType::INTEGER],
            [CustomFieldType::TEXT, CustomFieldType::DECIMAL],
            [CustomFieldType::TEXT, CustomFieldType::DATE],
            [CustomFieldType::TEXT, CustomFieldType::DATETIME],
            [CustomFieldType::LONG_TEXT, CustomFieldType::TEXT],
            [CustomFieldType::DECIMAL, CustomFieldType::INTEGER],
            [CustomFieldType::CURRENCY, CustomFieldType::INTEGER],
            [CustomFieldType::DATETIME, CustomFieldType::DATE],
        ], true);
    }

    private static function isDestructive(string $fromType, string $toType): bool
    {
        return in_array([$fromType, $toType], [
            [CustomFieldType::MULTI_SELECT, CustomFieldType::PICKLIST],
            [CustomFieldType::LONG_TEXT, CustomFieldType::BOOLEAN],
            [CustomFieldType::TEXT, CustomFieldType::BOOLEAN],
            [CustomFieldType::PICKLIST, CustomFieldType::BOOLEAN],
        ], true);
    }
}
