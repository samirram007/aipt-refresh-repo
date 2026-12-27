<?php

namespace App\Modules\TenantModules\v1\CostAllocationRule\Database\Seeders;

use App\Modules\TenantModules\v1\CostAllocationRule\Models\CostAllocationRule;
use Illuminate\Database\Seeder;

class CostAllocationRuleSeeder extends Seeder
{
    public function run(): void
    {
        CostAllocationRule::create(['name' => 'Sample CostAllocationRule']);

        // Uncomment to use factory if available
        // CostAllocationRule::factory()->count(10)->create();
    }
}
