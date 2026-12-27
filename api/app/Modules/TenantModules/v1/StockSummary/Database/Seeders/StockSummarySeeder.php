<?php

namespace App\Modules\TenantModules\v1\StockSummary\Database\Seeders;

use App\Modules\TenantModules\v1\StockSummary\Models\StockSummary;
use Illuminate\Database\Seeder;

class StockSummarySeeder extends Seeder
{
    public function run(): void
    {
        StockSummary::create(['name' => 'Sample StockSummary']);

        // Uncomment to use factory if available
        // StockSummary::factory()->count(10)->create();
    }
}
