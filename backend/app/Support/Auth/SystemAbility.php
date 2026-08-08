<?php

namespace App\Support\Auth;

final class SystemAbility
{
    public const ACCESS_TENANT = 'tenant.access';

    public const VIEW_AUTHENTICATED_USER = 'auth.me.view';

    public const VIEW_TENANT_ADMIN = 'admin.tenant.view';

    public const MANAGE_TENANT_SETTINGS = 'admin.tenant.manage';

    public const VIEW_USERS = 'admin.users.view';

    public const MANAGE_USERS = 'admin.users.manage';

    public const INVITE_USERS = 'admin.users.invite';

    public const SUSPEND_USERS = 'admin.users.suspend';

    public const VIEW_TEAMS = 'admin.teams.view';

    public const MANAGE_TEAMS = 'admin.teams.manage';

    public const VIEW_ROLES = 'admin.roles.view';

    public const MANAGE_ROLES = 'admin.roles.manage';

    public const VIEW_PERMISSION_SETS = 'admin.permission_sets.view';

    public const MANAGE_PERMISSION_SETS = 'admin.permission_sets.manage';

    public const VIEW_INVITATIONS = 'admin.invitations.view';

    public const MANAGE_INVITATIONS = 'admin.invitations.manage';

    public const VIEW_CONFIGURATION = 'admin.configuration.view';

    public const EDIT_CONFIGURATION_DRAFTS = 'admin.configuration.drafts.edit';

    public const VALIDATE_CONFIGURATION = 'admin.configuration.validate';

    public const ANALYZE_CONFIGURATION_IMPACT = 'admin.configuration.impact.analyze';

    public const PUBLISH_CONFIGURATION = 'admin.configuration.publish';

    public const ARCHIVE_CONFIGURATION = 'admin.configuration.archive';

    public const VIEW_CONFIGURATION_HISTORY = 'admin.configuration.history.view';
}
