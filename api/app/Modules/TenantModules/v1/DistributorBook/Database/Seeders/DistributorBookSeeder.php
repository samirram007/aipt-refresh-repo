<?php

namespace App\Modules\TenantModules\v1\DistributorBook\Database\Seeders;

use App\Modules\TenantModules\v1\DistributorBook\Models\DistributorBook;
use Illuminate\Database\Seeder;

class DistributorBookSeeder extends Seeder
{
    public function run(): void
    {
        DistributorBook::create(['name' => 'Sample DistributorBook']);

        // Uncomment to use factory if available
        // DistributorBook::factory()->count(10)->create();
    }
}
