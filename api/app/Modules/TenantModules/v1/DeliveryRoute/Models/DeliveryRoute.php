<?php

namespace App\Modules\TenantModules\v1\DeliveryRoute\Models;

use App\Modules\TenantModules\v1\DeliveryPlace\Models\DeliveryPlace;
use App\Modules\TenantModules\v1\StorageUnit\Models\StorageUnit;
use App\Modules\TenantModules\v1\Transporter\Models\Transporter;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'transporter_id',
    'source_place_id',
    'destination_place_id',
    'vehicle_no',
    'distance_km',
    'rate',
    'rate_unit_id',
    'estimated_time_in_minutes',
])]
#[Hidden([])]
class DeliveryRoute extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'delivery_routes';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'distance_km' => 'decimal:3',
            'rate' => 'decimal:2',
            'estimated_time_in_minutes' => 'decimal:2',
        ];
    }

    public function transporter(): BelongsTo
    {
        return $this->belongsTo(Transporter::class, 'transporter_id');
    }

    public function source_place(): BelongsTo
    {
        return $this->belongsTo(StorageUnit::class, 'source_place_id');
    }

    public function destination_place(): BelongsTo
    {
        return $this->belongsTo(DeliveryPlace::class, 'destination_place_id');
    }

    public function rate_unit(): BelongsTo
    {
        return $this->belongsTo(StorageUnit::class, 'rate_unit_id');
    }
}
