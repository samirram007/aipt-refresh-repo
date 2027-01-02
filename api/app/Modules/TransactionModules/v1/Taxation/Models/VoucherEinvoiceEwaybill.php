<?php

namespace App\Modules\TransactionModules\v1\Taxation\Models;

use App\Support\TenantTransactionBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'voucher_id', 'irn', 'ack_no', 'ack_date', 'signed_qr_code', 'einvoice_status', 'ewb_no',
    'ewb_date', 'ewb_valid_upto', 'distance_km', 'transport_mode', 'vehicle_type', 'ewb_status',
])]
#[Hidden([])]
class VoucherEinvoiceEwaybill extends TenantTransactionBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'voucher_einvoice_ewaybill';

    protected function casts(): array
    {
        return [
            'ack_date' => 'datetime',
            'ewb_date' => 'datetime',
            'ewb_valid_upto' => 'datetime',
        ];
    }
}
