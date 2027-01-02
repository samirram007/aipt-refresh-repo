<?php

namespace App\Modules\TransactionModules\v1\Distribution\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['company_id', 'user_id', 'name', 'phone', 'territory_id', 'is_active'])]
#[Hidden([])]
class Salesperson extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'salespersons';
}
