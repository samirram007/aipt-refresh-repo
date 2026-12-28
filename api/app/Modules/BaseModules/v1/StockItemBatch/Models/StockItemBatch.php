<?php

namespace App\Modules\BaseModules\v1\StockItemBatch\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'stock_item_id',
    'batch_no',
    'quantity',
    'storage_unit_id',
    'manufacture_date',
    'expiry_date',
    'status',

])]
#[Hidden([])]
class StockItemBatch extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'stock_item_batches';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'quantity' => 'decimal:3',
            'manufacture_date' => 'date',
            'expiry_date' => 'date',
        ];
    }
}
