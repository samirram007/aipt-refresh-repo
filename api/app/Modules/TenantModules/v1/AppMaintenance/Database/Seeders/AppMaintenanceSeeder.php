<?php

namespace App\Modules\TenantModules\v1\AppMaintenance\Database\Seeders;

use App\Modules\TenantModules\v1\AppMaintenance\Models\AppMaintenance;
use Illuminate\Database\Seeder;

class AppMaintenanceSeeder extends Seeder
{
    public function run(): void
    {
        AppMaintenance::create(['name' => 'Sample AppMaintenance']);

        // Uncomment to use factory if available
        // AppMaintenance::factory()->count(10)->create();
    }
}
