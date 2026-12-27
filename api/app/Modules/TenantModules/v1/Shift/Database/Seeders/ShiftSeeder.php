<?php

namespace App\Modules\TenantModules\v1\Shift\Database\Seeders;

use App\Modules\TenantModules\v1\Shift\Models\Shift;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        Shift::create(['name' => 'Sample Shift']);

        // Uncomment to use factory if available
        // Shift::factory()->count(10)->create();
    }
}
