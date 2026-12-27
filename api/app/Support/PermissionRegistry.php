<?php

namespace App\Support;

class PermissionRegistry
{
    public static function permissionsForRole(string $role): array
    {
        return config("crm_erp.role_permissions.{$role}", []);
    }

    public static function allows(string $role, string $permission): bool
    {
        $permissions = self::permissionsForRole($role);

        if (in_array('*', $permissions, true)) {
            return true;
        }

        if (in_array($permission, $permissions, true)) {
            return true;
        }

        $prefix = explode('.', $permission)[0].'.*';

        return in_array($prefix, $permissions, true);
    }
}
