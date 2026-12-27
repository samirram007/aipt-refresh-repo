<?php

namespace App\Modules\TenantModules\v1\CostCategory\Database\Seeders;

use App\Modules\TenantModules\v1\CostCategory\Models\CostCategory;
use Illuminate\Database\Seeder;

class CostCategorySeeder extends Seeder
{
    public function run(): void
    {
        CostCategory::create(['name' => 'Sample CostCategory']);

        // Uncomment to use factory if available
        // CostCategory::factory()->count(10)->create();
    }
}
