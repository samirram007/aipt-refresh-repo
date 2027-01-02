<?php

namespace App\Modules\BaseModules\v1\VoucherConfig\Models;

use App\Modules\BaseModules\v1\VoucherType\Models\VoucherType;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class VoucherClass extends TenantBaseModel
{
    use HasUuids;

    protected $table = 'voucher_classes';

    protected $fillable = [
        'company_id',
        'voucher_type_id',
        'name',
        'code',
        'description',
        'is_default',
        'status',
        'capabilities',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
            'capabilities' => 'array',
        ];
    }

    public function voucherType(): BelongsTo
    {
        return $this->belongsTo(VoucherType::class, 'voucher_type_id');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(VoucherClassVersion::class, 'voucher_class_id')->orderByDesc('version');
    }

    public function publishedVersion(): HasOne
    {
        return $this->hasOne(VoucherClassVersion::class, 'voucher_class_id')
            ->where('status', 'published')
            ->latestOfMany('version');
    }

    public function numberingPolicy(): HasOne
    {
        return $this->hasOne(VoucherNumberingPolicy::class, 'voucher_class_id');
    }

    public function numberingSeries(): HasMany
    {
        return $this->hasMany(VoucherNumberingSeries::class, 'voucher_class_id')->orderBy('priority');
    }

    public function vouchers(): HasMany
    {
        return $this->hasMany(Voucher::class, 'voucher_class_id');
    }
}
