<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Models;

use App\Modules\TenantModules\v1\VoucherType\Models\VoucherType;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VoucherClassificationGroup extends TenantBaseModel
{
    use HasUuids;

    protected $table = 'voucher_classification_groups';

    protected $fillable = ['code', 'name', 'description', 'icon', 'status'];

    public function voucherTypes(): HasMany
    {
        return $this->hasMany(VoucherType::class, 'classification_group_id');
    }
}
