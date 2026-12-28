<?php

namespace App\Modules\BaseModules\v1\StockItemPrice\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'stock_item_id',
    'pricing_method',
    'price',
    'markup_percent',
    'discount_percent',
    'currency',
    'customer_id',
    'customer_group_id',
    'region_id',
    'channel',
    'effective_from',
    'effective_to',

])]
#[Hidden([])]
class StockItemPrice extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'stock_item_prices';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'price' => 'decimal:2',
            'markup_percent' => 'decimal:2',
            'discount_percent' => 'decimal:2',
            'effective_from' => 'date',
            'effective_to' => 'date',
        ];
    }
}
