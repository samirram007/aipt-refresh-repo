<?php

namespace App\Modules\TransactionModules\v1\Distribution\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['scheme_id', 'trigger_item_id', 'min_qty', 'free_item_id', 'free_qty', 'discount_percent', 'discount_amount'])]
#[Hidden([])]
class TradeSchemeRule extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'trade_scheme_rules';
}
