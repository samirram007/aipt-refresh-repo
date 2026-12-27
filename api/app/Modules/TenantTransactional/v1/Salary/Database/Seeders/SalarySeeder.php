<?php

namespace App\Modules\TenantTransactional\v1\Salary\Database\Seeders;

use App\Modules\TenantTransactional\v1\Salary\Models\Salary;
use Illuminate\Database\Seeder;

class SalarySeeder extends Seeder
{
    public function run(): void
    {
        Salary::create(['name' => 'Sample Salary']);

        // Uncomment to use factory if available
        // Salary::factory()->count(10)->create();
    }
}
