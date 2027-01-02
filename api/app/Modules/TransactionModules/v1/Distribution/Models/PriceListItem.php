<?php

namespace App\Modules\TransactionModules\v1\Distribution\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['price_list_id', 'stock_item_id', 'min_qty', 'max_qty', 'rate', 'discount_percent'])]
#[Hidden([])]
class PriceListItem extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'price_list_items';
}
