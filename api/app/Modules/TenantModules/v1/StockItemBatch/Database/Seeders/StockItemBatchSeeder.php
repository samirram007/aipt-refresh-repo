<?php

namespace App\Modules\TenantModules\v1\StockItemBatch\Database\Seeders;

use App\Modules\TenantModules\v1\StockItemBatch\Models\StockItemBatch;
use Illuminate\Database\Seeder;

class StockItemBatchSeeder extends Seeder
{
    public function run(): void
    {
        StockItemBatch::create(['name' => 'Sample StockItemBatch']);

        // Uncomment to use factory if available
        // StockItemBatch::factory()->count(10)->create();
    }
}
