<?php

namespace App\Modules\TenantModules\v1\Designation\Database\Seeders;

use App\Modules\TenantModules\v1\Designation\Models\Designation;
use Illuminate\Database\Seeder;

class DesignationSeeder extends Seeder
{
    public function run(): void
    {
        Designation::create(['id' => '101', 'name' => 'Primary', 'code' => 'PRI', 'status' => 'active']);

        // Uncomment to use factory if available
        // Designation::factory()->count(10)->create();
    }
}
