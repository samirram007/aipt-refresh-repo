<?php

namespace App\Modules\BaseModules\v1\VoucherType\Models;

use App\Modules\BaseModules\v1\VoucherCategory\Models\VoucherCategory;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherClass;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherClassificationGroup;
use App\Modules\TransactionModules\v1\Voucher\Models\Voucher;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'parent_id',
    'code',
    'print_name',
    'alias',
    'description',
    'voucher_category_id',
    'is_financial',
    'is_effecting',
    'is_hidden',
    'is_system',
    'status',
    'icon',
    'company_id',
    'category_id',
    'parent_type_id',
    'classification_group_id',
    'base_voucher_type_id',
    'origin',
    'capabilities',
    'default_class_id',
    'settings',
    'numbering_mode',
    'numbering_method',
    'print_after_save',
    'is_system_default',
    'is_active',
    'default_voucher_number_prefix',
    'default_voucher_number_length',
    'requires_approval',
    'voucher_number_period',
])]
#[Hidden([])]
class VoucherType extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'voucher_types';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'capabilities' => 'array',
            'settings' => 'array',
            'is_financial' => 'boolean',
            'is_effecting' => 'boolean',
            'is_hidden' => 'boolean',
            'is_system' => 'boolean',
            'print_after_save' => 'boolean',
            'is_system_default' => 'boolean',
            'is_active' => 'boolean',
            'requires_approval' => 'boolean',
            'default_voucher_number_length' => 'integer',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(VoucherType::class, 'parent_id');
    }

    public function voucher_category(): BelongsTo
    {
        return $this->belongsTo(VoucherCategory::class);
    }

    public function voucher_classes(): HasMany
    {
        return $this->hasMany(VoucherClass::class, 'voucher_type_id');
    }

    public function voucherClasses(): HasMany
    {
        return $this->hasMany(VoucherClass::class, 'voucher_type_id');
    }

    public function classificationGroup(): BelongsTo
    {
        return $this->belongsTo(VoucherClassificationGroup::class, 'classification_group_id');
    }

    public function defaultClass(): BelongsTo
    {
        return $this->belongsTo(VoucherClass::class, 'default_class_id');
    }

    public function vouchers(): HasMany
    {
        return $this->hasMany(Voucher::class, 'voucher_type_id');
    }
}
