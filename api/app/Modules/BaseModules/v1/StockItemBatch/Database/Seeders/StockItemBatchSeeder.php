<?php

namespace App\Modules\BaseModules\v1\StockItemBatch\Database\Seeders;

use App\Modules\BaseModules\v1\StockItem\Models\StockItem;
use App\Modules\BaseModules\v1\StockItemBatch\Models\StockItemBatch;
use App\Modules\BaseModules\v1\StorageUnit\Models\StorageUnit;
use Illuminate\Database\Seeder;

class StockItemBatchSeeder extends Seeder
{
    public function run(): void
    {
        $stockItemId = StockItem::query()->value('id');
        $storageUnitId = StorageUnit::query()->value('id');
        if (! $stockItemId || ! $storageUnitId) {
            return;
        }

        StockItemBatch::create([
            'stock_item_id' => $stockItemId,
            'batch_no' => 'BATCH-SAMPLE',
            'quantity' => 1,
            'storage_unit_id' => $storageUnitId,
            'manufacture_date' => now()->toDateString(),
            'status' => 'active',
        ]);
    }
}
