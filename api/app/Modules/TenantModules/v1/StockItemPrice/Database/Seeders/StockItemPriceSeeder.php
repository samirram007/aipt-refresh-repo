<?php

namespace App\Modules\TenantModules\v1\StockItemPrice\Database\Seeders;

use App\Modules\TenantModules\v1\StockItemPrice\Models\StockItemPrice;
use Illuminate\Database\Seeder;

class StockItemPriceSeeder extends Seeder
{
    public function run(): void
    {
        StockItemPrice::create(['name' => 'Sample StockItemPrice']);

        // Uncomment to use factory if available
        // StockItemPrice::factory()->count(10)->create();
    }
}
