<?php

namespace App\Support\Configuration;

use App\Support\Auth\SystemAbility;

final class ConfigurationTypeRegistry
{
    /**
     * @return array<string, ConfigurationTypeDefinition>
     */
    public static function definitions(): array
    {
        $definitions = [
            new ConfigurationTypeDefinition(
                ConfigurationType::CONFIGURABLE_MODULE,
                'Configurable module target',
                'structural',
                'configuration.schema.configurable_module',
                'configuration.dependencies.configurable_module',
                'configuration.publish.configurable_module',
                'configuration:modules',
                self::standardOperations(),
                true,
            ),
            new ConfigurationTypeDefinition(
                ConfigurationType::CUSTOM_FIELD,
                'Custom field',
                'structural',
                'configuration.schema.custom_field',
                'configuration.dependencies.custom_field',
                'configuration.publish.custom_field',
                'configuration:fields',
                self::standardOperations(),
                true,
            ),
            new ConfigurationTypeDefinition(
                ConfigurationType::LAYOUT,
                'Layout',
                'presentation',
                'configuration.schema.layout',
                'configuration.dependencies.layout',
                'configuration.publish.layout',
                'configuration:layouts',
                self::standardOperations(),
                true,
            ),
            new ConfigurationTypeDefinition(
                ConfigurationType::LIST_VIEW,
                'List view',
                'presentation',
                'configuration.schema.list_view',
                'configuration.dependencies.list_view',
                'configuration.publish.list_view',
                'configuration:list_views',
                self::standardOperations(),
                true,
            ),
            new ConfigurationTypeDefinition(
                ConfigurationType::VALIDATION_RULE,
                'Validation rule',
                'policy',
                'configuration.schema.validation_rule',
                'configuration.dependencies.validation_rule',
                'configuration.publish.validation_rule',
                'configuration:validation_rules',
                self::standardOperations(),
                true,
            ),
        ];

        return collect($definitions)
            ->mapWithKeys(fn (ConfigurationTypeDefinition $definition): array => [$definition->type => $definition])
            ->all();
    }

    public static function has(string $type): bool
    {
        return array_key_exists($type, self::definitions());
    }

    public static function get(string $type): ConfigurationTypeDefinition
    {
        return self::definitions()[$type] ?? throw UnknownConfigurationTypeException::forType($type);
    }

    public static function permissionFor(string $type, string $operation): string
    {
        return self::get($type)->permissionFor($operation);
    }

    /**
     * @return list<string>
     */
    public static function keys(): array
    {
        return array_keys(self::definitions());
    }

    /**
     * @return array<string, string>
     */
    private static function standardOperations(): array
    {
        return [
            ConfigurationOperation::VIEW => SystemAbility::VIEW_CONFIGURATION,
            ConfigurationOperation::EDIT_DRAFT => SystemAbility::EDIT_CONFIGURATION_DRAFTS,
            ConfigurationOperation::VALIDATE => SystemAbility::VALIDATE_CONFIGURATION,
            ConfigurationOperation::ANALYZE_IMPACT => SystemAbility::ANALYZE_CONFIGURATION_IMPACT,
            ConfigurationOperation::PUBLISH => SystemAbility::PUBLISH_CONFIGURATION,
            ConfigurationOperation::ARCHIVE => SystemAbility::ARCHIVE_CONFIGURATION,
            ConfigurationOperation::VIEW_HISTORY => SystemAbility::VIEW_CONFIGURATION_HISTORY,
        ];
    }
}
