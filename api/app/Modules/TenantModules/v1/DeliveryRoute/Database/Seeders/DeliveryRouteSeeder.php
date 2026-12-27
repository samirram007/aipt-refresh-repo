<?php

namespace App\Modules\TenantModules\v1\DeliveryRoute\Database\Seeders;

use App\Modules\TenantModules\v1\DeliveryRoute\Models\DeliveryRoute;
use Illuminate\Database\Seeder;

class DeliveryRouteSeeder extends Seeder
{
    public function run(): void
    {
        DeliveryRoute::create(['name' => 'Sample DeliveryRoute']);

        // Uncomment to use factory if available
        // DeliveryRoute::factory()->count(10)->create();
    }
}
