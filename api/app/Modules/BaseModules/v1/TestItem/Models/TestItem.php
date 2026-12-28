<?php

namespace App\Modules\BaseModules\v1\TestItem\Models;

use App\Modules\BaseModules\v1\StockItem\Models\StockItem;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'name',
    'code',
    'description',
    'status',
    'icon',
])]
class TestItem extends StockItem
{
    use HasFactory, HasUuids;

    protected $table = 'test_items';

    protected function casts(): array
    {
        return [];
    }
}
