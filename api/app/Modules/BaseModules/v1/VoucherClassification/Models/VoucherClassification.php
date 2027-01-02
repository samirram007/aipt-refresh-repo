<?php

namespace App\Modules\BaseModules\v1\VoucherClassification\Models;

use App\Modules\BaseModules\v1\VoucherType\Models\VoucherType;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'name',
    'code',
    'description',
    'status',
    'voucher_type_id',
    'company_id',
    'rules',
    'icon',
    'is_default',
    'is_active',
])]
#[Hidden([])]
class VoucherClassification extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'voucher_classifications';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'rules' => 'array',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function voucher_type(): BelongsTo
    {
        return $this->BelongsTo(VoucherType::class);
    }
}
