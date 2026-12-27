<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Models;

use App\Modules\TenantModules\v1\VoucherType\Models\VoucherType;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VoucherTypeOverride extends TenantBaseModel
{
    use HasUuids;

    protected $table = 'voucher_type_overrides';

    protected $fillable = [
        'company_id',
        'voucher_type_id',
        'name',
        'code',
        'description',
        'settings',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'settings' => 'array',
        ];
    }

    public function voucherType(): BelongsTo
    {
        return $this->belongsTo(VoucherType::class, 'voucher_type_id');
    }
}
