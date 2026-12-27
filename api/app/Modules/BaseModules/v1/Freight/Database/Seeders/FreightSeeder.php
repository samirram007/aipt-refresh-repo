<?php

namespace App\Modules\BaseModules\v1\Freight\Database\Seeders;

use App\Modules\BaseModules\v1\Freight\Models\Freight;
use Illuminate\Database\Seeder;

class FreightSeeder extends Seeder
{
    public function run(): void
    {
        Freight::create(['name' => 'Sample Freight']);

        // Uncomment to use factory if available
        // Freight::factory()->count(10)->create();
    }
}
