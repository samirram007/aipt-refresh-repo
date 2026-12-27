<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VoucherNumberingPolicy extends TenantBaseModel
{
    use HasUuids;

    protected $table = 'voucher_numbering_policies';

    protected $fillable = [
        'voucher_class_id',
        'numbering_method',
        'reset_frequency',
        'default_series_id',
        'allow_manual_override',
        'allow_backdated_entry',
        'allocation_stage',
        'gap_policy',
        'duplicate_policy',
        'numbering_scope',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'allow_manual_override' => 'boolean',
            'allow_backdated_entry' => 'boolean',
            'numbering_scope' => 'array',
        ];
    }

    public function voucherClass(): BelongsTo
    {
        return $this->belongsTo(VoucherClass::class, 'voucher_class_id');
    }
}
