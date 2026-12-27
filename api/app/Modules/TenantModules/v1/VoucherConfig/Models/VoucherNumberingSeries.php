<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VoucherNumberingSeries extends TenantBaseModel
{
    use HasUuids;

    protected $table = 'voucher_numbering_series';

    protected $fillable = [
        'voucher_class_id',
        'series_code',
        'prefix',
        'suffix',
        'starting_number',
        'minimum_digits',
        'reset_frequency',
        'branch_id',
        'fiscal_year_id',
        'active_from',
        'active_to',
        'priority',
        'is_default',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'starting_number' => 'integer',
            'minimum_digits' => 'integer',
            'priority' => 'integer',
            'is_default' => 'boolean',
            'active_from' => 'date',
            'active_to' => 'date',
        ];
    }

    public function voucherClass(): BelongsTo
    {
        return $this->belongsTo(VoucherClass::class, 'voucher_class_id');
    }
}
