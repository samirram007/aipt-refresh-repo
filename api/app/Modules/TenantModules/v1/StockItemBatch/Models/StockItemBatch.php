<?php

namespace App\Modules\TenantModules\v1\StockItemBatch\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'name',
    'code',
    'description',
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
        ];
    }
}
