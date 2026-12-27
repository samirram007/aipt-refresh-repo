<?php

namespace App\Modules\TenantModules\v1\SalaryComponent\Database\Seeders;

use App\Modules\TenantModules\v1\SalaryComponent\Models\SalaryComponent;
use Illuminate\Database\Seeder;

class SalaryComponentSeeder extends Seeder
{
    public function run(): void
    {
        SalaryComponent::create(['name' => 'Sample SalaryComponent']);

        // Uncomment to use factory if available
        // SalaryComponent::factory()->count(10)->create();
    }
}
