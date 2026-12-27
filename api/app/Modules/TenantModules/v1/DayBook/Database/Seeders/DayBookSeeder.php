<?php

namespace App\Modules\TenantModules\v1\DayBook\Database\Seeders;

use App\Modules\TenantModules\v1\DayBook\Models\DayBook;
use Illuminate\Database\Seeder;

class DayBookSeeder extends Seeder
{
    public function run(): void
    {
        DayBook::create(['name' => 'Sample DayBook']);

        // Uncomment to use factory if available
        // DayBook::factory()->count(10)->create();
    }
}
