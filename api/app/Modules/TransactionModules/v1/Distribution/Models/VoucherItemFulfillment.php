<?php

namespace App\Modules\TransactionModules\v1\Distribution\Models;

use App\Support\TenantTransactionBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['source_voucher_id', 'target_voucher_id', 'stock_item_id', 'fulfilled_qty'])]
#[Hidden([])]
class VoucherItemFulfillment extends TenantTransactionBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'voucher_item_fulfillments';
}
