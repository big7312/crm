<?php

namespace App\Support\Configuration;

final class ConfigurableModuleCatalog
{
    public const ACCOUNT = 'account';

    public const CONTACT = 'contact';

    public const LEAD = 'lead';

    /**
     * @return array<string, ConfigurableModuleDefinition>
     */
    public static function definitions(): array
    {
        $definitions = [
            new ConfigurableModuleDefinition(
                self::ACCOUNT,
                'Account',
                'Accounts',
                'System-defined target descriptor for the future Account core domain.',
                true,
                true,
                false,
                true,
                true,
                true,
                true,
                'name',
                'owner',
                'standard',
                'supported',
                'F3',
            ),
            new ConfigurableModuleDefinition(
                self::CONTACT,
                'Contact',
                'Contacts',
                'System-defined target descriptor for the future Contact core domain.',
                true,
                true,
                false,
                true,
                true,
                true,
                true,
                'full_name',
                'owner',
                'standard',
                'supported',
                'F3',
            ),
            new ConfigurableModuleDefinition(
                self::LEAD,
                'Lead',
                'Leads',
                'System-defined target descriptor for the future Lead core domain.',
                true,
                true,
                false,
                true,
                true,
                true,
                true,
                'display_name',
                'owner',
                'standard',
                'supported',
                'F3',
            ),
        ];

        return collect($definitions)
            ->mapWithKeys(fn (ConfigurableModuleDefinition $definition): array => [$definition->key => $definition])
            ->all();
    }

    public static function has(string $key): bool
    {
        return array_key_exists($key, self::definitions());
    }

    /**
     * @return list<string>
     */
    public static function keys(): array
    {
        return array_keys(self::definitions());
    }
}
