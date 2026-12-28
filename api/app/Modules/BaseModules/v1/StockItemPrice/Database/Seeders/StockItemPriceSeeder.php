<?php

namespace App\Modules\BaseModules\v1\StockItemPrice\Database\Seeders;

use App\Modules\BaseModules\v1\StockItem\Models\StockItem;
use App\Modules\BaseModules\v1\StockItemPrice\Models\StockItemPrice;
use Illuminate\Database\Seeder;

class StockItemPriceSeeder extends Seeder
{
    public function run(): void
    {
        $stockItemId = StockItem::query()->value('id');
        if (! $stockItemId) {
            return;
        }

        StockItemPrice::create([
            'stock_item_id' => $stockItemId,
            'pricing_method' => 'list',
            'price' => 100,
            'currency' => 'INR',
            'effective_from' => now()->toDateString(),
        ]);
    }
}
