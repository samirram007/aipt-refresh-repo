<?php

namespace App\Modules\TenantModules\v1\StockUnit\Models;

use App\Enums\QuantityType;
use App\Enums\UnitType;
use App\Modules\TenantModules\v1\UniqueQuantityCode\Models\UniqueQuantityCode;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'name',
    'code',
    'description',
    'status',
    'unit_type',
    'quantity_type',
    'icon',
    'unique_quantity_code_id',
    'primary_stock_unit_id', // assuming 'Pieces' is id 11
    'secondary_stock_unit_id',
    'conversion_factor',
    'no_of_decimal_places',

])]
#[Hidden([])]
class StockUnit extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'stock_units';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'unit_type' => UnitType::class,
            'quantity_type' => QuantityType::class,
            'conversion_factor' => 'decimal:6',
        ];
    }

    public function primary_stock_unit(): BelongsTo
    {
        return $this->belongsTo(StockUnit::class);
    }

    public function secondary_stock_unit(): BelongsTo
    {
        return $this->belongsTo(StockUnit::class);
    }

    public function unique_quantity_code(): BelongsTo
    {
        return $this->belongsTo(UniqueQuantityCode::class);
    }
}
