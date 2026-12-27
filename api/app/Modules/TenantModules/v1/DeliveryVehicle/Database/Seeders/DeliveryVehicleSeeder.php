<?php

namespace App\Modules\TenantModules\v1\DeliveryVehicle\Database\Seeders;

use App\Modules\TenantModules\v1\DeliveryVehicle\Models\DeliveryVehicle;
use Illuminate\Database\Seeder;

class DeliveryVehicleSeeder extends Seeder
{
    public function run(): void
    {
        DeliveryVehicle::create(['name' => 'Sample DeliveryVehicle']);

        // Uncomment to use factory if available
        // DeliveryVehicle::factory()->count(10)->create();
    }
}
