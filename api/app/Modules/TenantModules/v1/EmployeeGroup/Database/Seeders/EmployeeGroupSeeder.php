<?php

namespace App\Modules\TenantModules\v1\EmployeeGroup\Database\Seeders;

use App\Modules\TenantModules\v1\EmployeeGroup\Models\EmployeeGroup;
use Illuminate\Database\Seeder;

class EmployeeGroupSeeder extends Seeder
{
    public function run(): void
    {
        EmployeeGroup::create(['id' => '101', 'name' => 'Primary', 'code' => 'PRI', 'status' => 'active']);

        // Uncomment to use factory if available
        // EmployeeGroup::factory()->count(10)->create();
    }
}
