<?php

namespace App\Modules\TransactionModules\v1\Distribution\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['company_id', 'name', 'effective_from', 'is_active'])]
#[Hidden([])]
class PriceList extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'price_lists';

    protected function casts(): array
    {
        return ['effective_from' => 'date', 'is_active' => 'boolean'];
    }
}
