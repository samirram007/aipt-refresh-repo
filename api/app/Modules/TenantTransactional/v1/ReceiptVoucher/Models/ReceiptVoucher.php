<?php

namespace App\Modules\TenantTransactional\v1\ReceiptVoucher\Models;

use App\Support\TenantTransactionBaseModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReceiptVoucher extends TenantTransactionBaseModel
{
    use HasFactory, HasUuids;

    protected static function booted()
    {
        static::addGlobalScope('receipt_voucher', function ($q) {
            $q->where('voucher_type_id', 1003);
        });
    }
}
