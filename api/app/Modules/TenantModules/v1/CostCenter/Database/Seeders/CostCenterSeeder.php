<?php

namespace App\Modules\TenantModules\v1\CostCenter\Database\Seeders;

use App\Modules\TenantModules\v1\CostCenter\Models\CostCenter;
use Illuminate\Database\Seeder;

class CostCenterSeeder extends Seeder
{
    public function run(): void
    {
        CostCenter::create(['name' => 'Sample CostCenter']);

        // Uncomment to use factory if available
        // CostCenter::factory()->count(10)->create();
    }
}
