<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VoucherNumberAllocation extends TenantBaseModel
{
    use HasUuids;

    protected $table = 'voucher_number_allocations';

    protected $fillable = [
        'series_id',
        'sequence_id',
        'scope_key',
        'voucher_id',
        'allocated_number',
        'previous_number',
        'new_number',
        'is_manual',
        'reason',
        'allocated_by',
        'allocated_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'previous_number' => 'integer',
            'new_number' => 'integer',
            'is_manual' => 'boolean',
            'allocated_at' => 'datetime',
        ];
    }

    public function series(): BelongsTo
    {
        return $this->belongsTo(VoucherNumberingSeries::class, 'series_id');
    }
}
