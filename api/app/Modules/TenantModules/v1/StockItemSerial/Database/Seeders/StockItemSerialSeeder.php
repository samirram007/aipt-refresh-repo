<?php

namespace App\Modules\TenantModules\v1\StockItemSerial\Database\Seeders;

use App\Modules\TenantModules\v1\StockItemSerial\Models\StockItemSerial;
use Illuminate\Database\Seeder;

class StockItemSerialSeeder extends Seeder
{
    public function run(): void
    {
        StockItemSerial::create(['name' => 'Sample StockItemSerial']);

        // Uncomment to use factory if available
        // StockItemSerial::factory()->count(10)->create();
    }
}
