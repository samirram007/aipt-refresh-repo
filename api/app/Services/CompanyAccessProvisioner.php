<?php

namespace App\Services;

use App\Modules\BaseModules\v1\Role\Database\Seeders\RoleSeeder;
use App\Modules\BaseModules\v1\Role\Models\Role;
use App\Modules\BaseModules\v1\RolePermission\Database\Seeders\RolePermissionSeeder;
use App\Modules\BaseModules\v1\User\Database\Seeders\DeveloperAccountSeeder;
use App\Modules\BaseModules\v1\User\Models\UserAccount;
use App\Modules\BaseModules\v1\UserRole\Models\UserRole;
use App\Modules\CentralModule\v1\AppModule\Database\Seeders\AppModuleSeeder;
use App\Modules\CentralModule\v1\AppModuleFeature\Database\Seeders\AppModuleFeatureSeeder;
use App\Modules\CentralModule\v1\AppModuleFeature\Database\Seeders\MenuFeatureSeeder;
use App\Modules\CentralModule\v1\AppModuleFeature\Database\Seeders\MenuViewFeatureSeeder;

/**
 * Seeds central app modules/features and company-scoped roles, permissions and
 * the developer account. Every operation is idempotent and safe to re-run.
 */
class CompanyAccessProvisioner
{
    public function seedCentral(): void
    {
        (new AppModuleSeeder)->run();
        (new AppModuleFeatureSeeder)->run();
        (new MenuFeatureSeeder)->run();
        (new MenuViewFeatureSeeder)->run();
    }

    /**
     * Seed access control data in the currently configured company connection.
     */
    public function seedCompany(?string $companyId = null): UserAccount
    {
        (new RoleSeeder)->run();
        (new RolePermissionSeeder)->run();

        $developer = (new DeveloperAccountSeeder)->run($companyId);

        $this->assignDefaultAdminRoles($developer->email);

        return $developer;
    }

    public function assignRole(string $userId, string $roleCode): void
    {
        $roleId = Role::query()->where('code', $roleCode)->value('id');

        if (! $roleId) {
            return;
        }

        UserRole::query()->firstOrCreate([
            'user_id' => $userId,
            'role_id' => $roleId,
        ]);
    }

    /**
     * Give existing admin users the ADMIN role when they have no role yet.
     */
    private function assignDefaultAdminRoles(string $developerEmail): void
    {
        $adminRoleId = Role::query()->where('code', 'ADMIN')->value('id');

        if (! $adminRoleId) {
            return;
        }

        $adminUsers = UserAccount::query()
            ->where('user_type', 'admin')
            ->where('email', '!=', strtolower($developerEmail))
            ->get();

        foreach ($adminUsers as $user) {
            if ($user->roles()->exists()) {
                continue;
            }

            UserRole::query()->firstOrCreate([
                'user_id' => $user->id,
                'role_id' => $adminRoleId,
            ]);
        }
    }
}
