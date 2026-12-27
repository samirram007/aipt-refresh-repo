<?php

namespace App\Modules\TenantModules\v1\Setting\Database\Seeders;

use App\Modules\TenantModules\v1\Setting\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::create(['name' => 'Sample Setting']);

        // Uncomment to use factory if available
        // Setting::factory()->count(10)->create();
    }
}
