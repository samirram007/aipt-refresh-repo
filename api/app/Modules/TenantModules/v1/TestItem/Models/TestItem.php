<?php

namespace App\Modules\TenantModules\v1\TestItem\Models;

use App\Modules\TenantModules\v1\StockItem\Models\StockItem;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TestItem extends StockItem
{
    use HasFactory, HasUuids;

    protected function casts(): array
    {
        return [];
    }
}
