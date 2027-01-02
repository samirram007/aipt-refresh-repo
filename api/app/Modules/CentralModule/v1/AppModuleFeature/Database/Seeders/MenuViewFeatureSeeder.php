<?php

namespace App\Modules\CentralModule\v1\AppModuleFeature\Database\Seeders;

use App\Modules\CentralModule\v1\AppModule\Models\AppModule;
use App\Modules\CentralModule\v1\AppModuleFeature\Models\AppModuleFeature;
use Illuminate\Database\Seeder;

class MenuViewFeatureSeeder extends Seeder
{
    public const EXTRA_FEATURES = [
        ['code' => 'LANGUAGE_MENU_VIEW', 'name' => 'Language Menu'],
        ['code' => 'JOURNAL_MENU_VIEW', 'name' => 'Journal Menu'],
        ['code' => 'POST_MENU_VIEW', 'name' => 'Post Menu'],
        ['code' => 'APP_MAINTENANCE_MENU_VIEW', 'name' => 'App Maintenance Menu'],
        ['code' => 'MODULE_MENU_VIEW', 'name' => 'Module Menu'],
    ];

    public function run(): void
    {
        $adminModuleId = AppModule::query()->where('code', 'ADMIN')->value('id');

        if (! $adminModuleId) {
            $this->command?->warn('Administration module not found. Run AppModuleSeeder first.');

            return;
        }

        foreach (self::EXTRA_FEATURES as $feature) {
            AppModuleFeature::query()->updateOrCreate(
                ['code' => $feature['code']],
                [
                    'app_module_id' => $adminModuleId,
                    'name' => $feature['name'],
                    'icon' => 'List',
                    'status' => 'active',
                ],
            );
        }
    }
}
