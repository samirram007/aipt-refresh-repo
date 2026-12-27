<?php

namespace App\Modules\TenantModules\v1\StockItemStorageUnit\Database\Seeders;

use App\Modules\TenantModules\v1\StockItemStorageUnit\Models\StockItemStorageUnit;
use Illuminate\Database\Seeder;

class StockItemStorageUnitSeeder extends Seeder
{
    public function run(): void
    {
        StockItemStorageUnit::create(['name' => 'Sample StockItemStorageUnit']);

        // Uncomment to use factory if available
        // StockItemStorageUnit::factory()->count(10)->create();
    }
}
