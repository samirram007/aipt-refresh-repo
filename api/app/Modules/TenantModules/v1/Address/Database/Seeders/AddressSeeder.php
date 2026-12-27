<?php

namespace App\Modules\TenantModules\v1\Address\Database\Seeders;

use App\Modules\TenantModules\v1\Address\Models\Address;
use Illuminate\Database\Seeder;

class AddressSeeder extends Seeder
{
    public function run(): void
    {
        Address::create(['name' => 'Sample Address']);

        // Uncomment to use factory if available
        // Address::factory()->count(10)->create();
    }
}
