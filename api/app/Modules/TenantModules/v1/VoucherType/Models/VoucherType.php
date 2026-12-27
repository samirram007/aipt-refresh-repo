<?php

namespace App\Modules\TenantModules\v1\VoucherType\Models;

use App\Modules\TenantModules\v1\VoucherCategory\Models\VoucherCategory;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'name',
    'parent_id',
    'code',
    'print_name',
    'description',
    'voucher_category_id',
    'is_financial',
    'is_effecting',
    'is_hidden',
    'is_system',
    'status',
    'icon',
    'company_id',
    'classification_group_id',
    'base_voucher_type_id',
    'origin',
    'capabilities',
    'default_class_id',
    'settings',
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
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->BelongsTo(VoucherType::class);
    }

    public function voucher_category(): BelongsTo
    {
        return $this->BelongsTo(VoucherCategory::class);
    }
}
