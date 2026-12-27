<?php

namespace App\Modules\TenantModules\v1\VoucherCategory\Models;

use App\Modules\TenantModules\v1\VoucherType\Models\VoucherType;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'code',
    'description',
    'module_link',
    'status',
    'icon',

])]
#[Hidden([])]
class VoucherCategory extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'voucher_categories';

    protected function casts(): array
    {
        return [

        ];
    }

    public function voucher_types(): HasMany
    {
        return $this->hasMany(VoucherType::class);
    }
}
