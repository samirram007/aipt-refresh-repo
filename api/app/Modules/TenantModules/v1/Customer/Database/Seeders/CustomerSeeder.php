<?php

namespace App\Modules\TenantModules\v1\Customer\Database\Seeders;

use App\Modules\TenantModules\v1\Customer\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::create(['name' => 'Sample Customer']);

        // Uncomment to use factory if available
        // Customer::factory()->count(10)->create();
    }
}
