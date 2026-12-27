<?php

namespace App\Modules\TenantModules\v1\StockCategory\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'code',
    'description',
    'status',
    'parent_id',

])]
#[Hidden([])]
class StockCategory extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'stock_categories';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(StockCategory::class);
    }

    public function child(): HasMany
    {
        return $this->hasMany(StockCategory::class, 'parent_stock_category_id', 'id');
    }
}
