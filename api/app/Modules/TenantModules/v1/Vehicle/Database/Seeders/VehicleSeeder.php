<?php

namespace App\Modules\TenantModules\v1\Vehicle\Database\Seeders;

use App\Modules\TenantModules\v1\Vehicle\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        Vehicle::create(['name' => 'Sample Vehicle']);

        // Uncomment to use factory if available
        // Vehicle::factory()->count(10)->create();
    }
}
