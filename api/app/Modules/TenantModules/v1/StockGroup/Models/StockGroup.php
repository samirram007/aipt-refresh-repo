<?php

namespace App\Modules\TenantModules\v1\StockGroup\Models;

use App\Enums\ActiveInactive;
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
    'should_quantities_of_items_be_added',

])]
#[Hidden([])]
class StockGroup extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'stock_groups';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'status' => ActiveInactive::class,
            'should_quantities_of_items_be_added' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(StockGroup::class);
    }

    public function child(): HasMany
    {
        return $this->hasMany(StockGroup::class, 'parent_stock_category_id', 'id');
    }
}
