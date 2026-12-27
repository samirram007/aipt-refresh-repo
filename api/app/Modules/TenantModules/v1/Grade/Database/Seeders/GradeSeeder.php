<?php

namespace App\Modules\TenantModules\v1\Grade\Database\Seeders;

use App\Modules\TenantModules\v1\Grade\Models\Grade;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    public function run(): void
    {
        Grade::create(['id' => '101', 'name' => 'Primary', 'code' => 'PRI', 'status' => 'active']);

        // Uncomment to use factory if available
        // Grade::factory()->count(10)->create();
    }
}
