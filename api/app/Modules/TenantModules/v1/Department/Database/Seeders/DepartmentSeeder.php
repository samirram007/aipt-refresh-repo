<?php

namespace App\Modules\TenantModules\v1\Department\Database\Seeders;

use App\Modules\TenantModules\v1\Department\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        Department::create(['id' => '101', 'name' => 'Primary', 'code' => 'PRI', 'status' => 'active']);

        // Uncomment to use factory if available
        // Department::factory()->count(10)->create();
    }
}
