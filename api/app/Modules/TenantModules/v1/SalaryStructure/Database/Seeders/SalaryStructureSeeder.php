<?php

namespace App\Modules\TenantModules\v1\SalaryStructure\Database\Seeders;

use App\Modules\TenantModules\v1\SalaryStructure\Models\SalaryStructure;
use Illuminate\Database\Seeder;

class SalaryStructureSeeder extends Seeder
{
    public function run(): void
    {
        SalaryStructure::create(['name' => 'Sample SalaryStructure']);

        // Uncomment to use factory if available
        // SalaryStructure::factory()->count(10)->create();
    }
}
