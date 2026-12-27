<?php

namespace App\Modules\TenantTransactional\v1\VoucherPaymentMode\Models;

use App\Support\TenantTransactionBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'name',
    'code',
    'description',
    'status',

])]
#[Hidden([])]
class VoucherPaymentMode extends TenantTransactionBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'voucher_payment_modes';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
