<?php

namespace App\Modules\TenantModules\v1\VoucherClassification\Models;

use App\Modules\TenantModules\v1\VoucherType\Models\VoucherType;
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
        ];
    }

    public function voucher_type(): BelongsTo
    {
        return $this->BelongsTo(VoucherType::class);
    }
}
