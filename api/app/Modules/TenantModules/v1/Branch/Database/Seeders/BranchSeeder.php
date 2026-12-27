<?php

namespace App\Modules\TenantModules\v1\Branch\Database\Seeders;

use App\Modules\TenantModules\v1\Branch\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        Branch::create(['name' => 'Sample Branch']);

        // Uncomment to use factory if available
        // Branch::factory()->count(10)->create();
    }
}
