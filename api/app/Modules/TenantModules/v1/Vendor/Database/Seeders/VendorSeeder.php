<?php

namespace App\Modules\TenantModules\v1\Vendor\Database\Seeders;

use App\Modules\TenantModules\v1\Vendor\Models\Vendor;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        Vendor::create(['name' => 'Sample Vendor']);

        // Uncomment to use factory if available
        // Vendor::factory()->count(10)->create();
    }
}
