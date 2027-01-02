<?php

namespace App\Modules\BaseModules\v1\RolePermission\Database\Seeders;

use App\Modules\BaseModules\v1\Role\Models\Role;
use App\Modules\BaseModules\v1\RolePermission\Models\RolePermission;
use App\Modules\CentralModule\v1\AppModuleFeature\Models\AppModuleFeature;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $allFeatures = AppModuleFeature::query()->get();

        if ($allFeatures->isEmpty()) {
            $this->command?->warn('No AppModuleFeatures found. Run AppModuleSeeder, AppModuleFeatureSeeder and MenuFeatureSeeder first.');

            return;
        }

        $roles = Role::query()->pluck('id', 'code');

        $fullAccessRoleCodes = ['SUPER_ADMIN', 'ADMIN', 'DEVELOPER'];
        $fullAccessRoleIds = collect($fullAccessRoleCodes)
            ->map(fn (string $code) => $roles[$code] ?? null)
            ->filter()
            ->values();

        if ($fullAccessRoleIds->isEmpty()) {
            $this->command?->warn('No roles found. Run RoleSeeder first.');

            return;
        }

        $count = 0;

        foreach ($allFeatures as $feature) {
            foreach ($fullAccessRoleIds as $roleId) {
                RolePermission::query()->updateOrCreate(
                    ['role_id' => $roleId, 'app_module_feature_id' => $feature->id],
                    ['is_allowed' => true],
                );
                $count++;
            }
        }

        $employeeMenuCodes = [
            'TRANSACTION_MENU_VIEW',
            'ACCOUNTS_MENU_VIEW',
            'VOUCHERS_MENU_VIEW',
            'RECEIPT_NOTE_MENU_VIEW',
            'DELIVERY_NOTE_MENU_VIEW',
            'CONVERSION_MENU_VIEW',
            'PHYSICAL_STOCK_MENU_VIEW',
            'OPENING_STOCK_MENU_VIEW',
            'DAYBOOK_MENU_VIEW',
            'FREIGHT_MENU_VIEW',
            'LANGUAGE_MENU_VIEW',
            'JOURNAL_MENU_VIEW',
            'POST_MENU_VIEW',
            'APP_MAINTENANCE_MENU_VIEW',
            'MODULE_MENU_VIEW',
        ];

        $employeeRoleId = $roles['EMPLOYEE'] ?? null;

        if ($employeeRoleId) {
            foreach (AppModuleFeature::query()->whereIn('code', $employeeMenuCodes)->get() as $feature) {
                RolePermission::query()->updateOrCreate(
                    ['role_id' => $employeeRoleId, 'app_module_feature_id' => $feature->id],
                    ['is_allowed' => true],
                );
                $count++;
            }
        }

        $moduleRolePermissions = [
            'RECEIPT_NOTE_EMPLOYEE' => [
                'GENERAL_MENU_VIEW',
                'DASHBOARD_MENU_VIEW',
                'TRANSACTION_MENU_VIEW',
                'RECEIPT_NOTE_MENU_VIEW',
                'REPORTS_MENU_VIEW',
                'RECEIPT_NOTE_REPORT_MENU_VIEW',
            ],
            'DELIVERY_NOTE_EMPLOYEE' => [
                'GENERAL_MENU_VIEW',
                'DASHBOARD_MENU_VIEW',
                'TRANSACTION_MENU_VIEW',
                'DELIVERY_NOTE_MENU_VIEW',
                'REPORTS_MENU_VIEW',
                'DELIVERY_NOTE_REPORT_MENU_VIEW',
            ],
            'FREIGHT_EMPLOYEE' => [
                'GENERAL_MENU_VIEW',
                'DASHBOARD_MENU_VIEW',
                'TRANSACTION_MENU_VIEW',
                'FREIGHT_MENU_VIEW',
                'REPORTS_MENU_VIEW',
                'FREIGHT_REPORT_MENU_VIEW',
            ],
            'CONVERSION_EMPLOYEE' => [
                'GENERAL_MENU_VIEW',
                'DASHBOARD_MENU_VIEW',
                'TRANSACTION_MENU_VIEW',
                'CONVERSION_MENU_VIEW',
                'REPORTS_MENU_VIEW',
                'CONVERSION_JOURNAL_REPORT_MENU_VIEW',
                'MANUFACTURING_JOURNAL_REPORT_MENU_VIEW',
            ],
            'PHYSICAL_STOCK_EMPLOYEE' => [
                'GENERAL_MENU_VIEW',
                'DASHBOARD_MENU_VIEW',
                'TRANSACTION_MENU_VIEW',
                'PHYSICAL_STOCK_MENU_VIEW',
                'REPORTS_MENU_VIEW',
                'STOCKSUMMARY_MENU_VIEW',
                'OPENING_ENTRY_REPORT_MENU_VIEW',
            ],
            'OPENING_STOCK_EMPLOYEE' => [
                'GENERAL_MENU_VIEW',
                'DASHBOARD_MENU_VIEW',
                'TRANSACTION_MENU_VIEW',
                'OPENING_STOCK_MENU_VIEW',
                'REPORTS_MENU_VIEW',
                'OPENING_STOCK_REPORT_MENU_VIEW',
                'OPENING_ENTRY_REPORT_MENU_VIEW',
                'OPENING_BALANCE_MENU_VIEW',
            ],
        ];

        foreach ($moduleRolePermissions as $roleCode => $featureCodes) {
            $roleId = $roles[$roleCode] ?? null;

            if (! $roleId) {
                $this->command?->warn("Role '{$roleCode}' not found. Run RoleSeeder first.");

                continue;
            }

            $features = AppModuleFeature::query()->whereIn('code', $featureCodes)->get();

            if ($features->isEmpty()) {
                $this->command?->warn("No features found for role '{$roleCode}'.");

                continue;
            }

            foreach ($features as $feature) {
                RolePermission::query()->updateOrCreate(
                    ['role_id' => $roleId, 'app_module_feature_id' => $feature->id],
                    ['is_allowed' => true],
                );
                $count++;
            }
        }

        $this->command?->info("RolePermissionSeeder: {$count} role permissions seeded.");
    }
}
