<?php

namespace App\Modules\TenantModules\v1\Holiday\Database\Seeders;

use App\Modules\TenantModules\v1\Holiday\Models\Holiday;
use Illuminate\Database\Seeder;

class HolidaySeeder extends Seeder
{
    public function run(): void
    {
        Holiday::create(['name' => 'Sample Holiday']);

        // Uncomment to use factory if available
        // Holiday::factory()->count(10)->create();
    }
}
