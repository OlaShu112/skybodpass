<?php

namespace App\Modules\Security\Support;

/**
 * Single source of truth for every permission key. The seeder syncs these into the
 * `permissions` table; the roles UI groups them by the keys below.
 */
class PermissionRegistry
{
    private const CRUD = ['view', 'create', 'update', 'delete'];

    public static function groups(): array
    {
        return [
            'Platform' => ['admin.access', 'dashboard.view'],
            'Users' => self::keys('users', [...self::CRUD, 'suspend']),
            'Roles & assignments' => self::keys('roles', [...self::CRUD, 'assign']),
            'Verification queue' => self::keys('verification', ['view', 'assign', 'review', 'escalate']),
            'Evidence' => self::keys('evidence', ['view', 'upload', 'download', 'delete']),
            'Compliance' => self::keys('compliance', ['view', 'manage', 'override']),
            'Franchises' => self::keys('franchises', [...self::CRUD, 'status']),
            'Territories' => self::keys('territories', self::CRUD),
            'Independent businesses' => self::keys('businesses', [...self::CRUD, 'status']),
            'Audit & security' => ['audit.view', 'security.view', 'security.manage'],
            'Settings' => ['settings.view', 'settings.manage'],
        ];
    }

    public static function all(): array
    {
        return array_merge(...array_values(self::groups()));
    }

    public static function describe(string $key): string
    {
        [$area, $action] = array_pad(explode('.', $key, 2), 2, '');

        return ucfirst(str_replace('_', ' ', $action)).' '.str_replace('_', ' ', $area);
    }

    private static function keys(string $area, array $actions): array
    {
        return array_map(fn ($a) => "$area.$a", $actions);
    }
}
