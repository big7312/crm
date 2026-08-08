<?php

namespace App\Support\Configuration;

final class CustomFieldTypeRegistry
{
    /**
     * @return array<string, CustomFieldTypeDefinition>
     */
    public static function definitions(): array
    {
        $definitions = [
            new CustomFieldTypeDefinition(CustomFieldType::TEXT, 'Text', false, true, true, true, true),
            new CustomFieldTypeDefinition(CustomFieldType::LONG_TEXT, 'Long text', false, true, true, false, false),
            new CustomFieldTypeDefinition(CustomFieldType::INTEGER, 'Integer', false, true, false, true, true),
            new CustomFieldTypeDefinition(CustomFieldType::DECIMAL, 'Decimal', false, true, false, true, true),
            new CustomFieldTypeDefinition(CustomFieldType::CURRENCY, 'Currency', false, true, false, true, true),
            new CustomFieldTypeDefinition(CustomFieldType::PERCENTAGE, 'Percentage', false, true, false, true, true),
            new CustomFieldTypeDefinition(CustomFieldType::BOOLEAN, 'Boolean', false, true, false, true, true),
            new CustomFieldTypeDefinition(CustomFieldType::DATE, 'Date', false, true, false, true, true),
            new CustomFieldTypeDefinition(CustomFieldType::DATETIME, 'Datetime', false, true, false, true, true),
            new CustomFieldTypeDefinition(CustomFieldType::EMAIL, 'Email', false, true, true, true, true),
            new CustomFieldTypeDefinition(CustomFieldType::PHONE, 'Phone', false, true, true, true, true),
            new CustomFieldTypeDefinition(CustomFieldType::URL, 'URL', false, true, true, true, true),
            new CustomFieldTypeDefinition(CustomFieldType::PICKLIST, 'Picklist', true, true, false, true, true),
            new CustomFieldTypeDefinition(CustomFieldType::MULTI_SELECT, 'Multi-select', true, true, false, true, false),
        ];

        return collect($definitions)
            ->mapWithKeys(fn (CustomFieldTypeDefinition $definition): array => [$definition->type => $definition])
            ->all();
    }

    public static function get(string $type): CustomFieldTypeDefinition
    {
        return self::definitions()[$type] ?? throw UnknownCustomFieldTypeException::forType($type);
    }

    public static function supportsOptions(string $type): bool
    {
        return self::get($type)->supportsOptions;
    }

    /**
     * @return list<string>
     */
    public static function keys(): array
    {
        return array_keys(self::definitions());
    }
}
