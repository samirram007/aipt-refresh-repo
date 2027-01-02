<?php

namespace App\Modules\TransactionModules\v1\Distribution\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['company_id', 'stock_item_id', 'batch_no', 'mfg_date', 'expiry_date', 'mrp', 'purchase_rate', 'sale_rate', 'is_active'])]
#[Hidden([])]
class ItemBatch extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'item_batches';

    protected function casts(): array
    {
        return ['mfg_date' => 'date', 'expiry_date' => 'date', 'is_active' => 'boolean'];
    }
}
