<?php

namespace App\Modules\TenantModules\v1\DeliveryPlace\Database\Seeders;

use App\Modules\TenantModules\v1\DeliveryPlace\Models\DeliveryPlace;
use Illuminate\Database\Seeder;

class DeliveryPlaceSeeder extends Seeder
{
    public function run(): void
    {
        DeliveryPlace::create(['name' => 'Sample DeliveryPlace']);

        // Uncomment to use factory if available
        // DeliveryPlace::factory()->count(10)->create();
    }
}
