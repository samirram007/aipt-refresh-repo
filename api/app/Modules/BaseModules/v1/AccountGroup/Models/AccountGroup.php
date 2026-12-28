<?php

namespace App\Modules\BaseModules\v1\AccountGroup\Models;

use App\Modules\BaseModules\v1\AccountLedger\Models\AccountLedger;
use App\Modules\BaseModules\v1\AccountNature\Models\AccountNature;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'name', 'code', 'account_nature_id', 'description', 'status', 'icon', 'is_primary',
])]
#[Hidden([])]
class AccountGroup extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'account_groups';

    public function account_nature()
    {
        return $this->belongsTo(AccountNature::class);
    }

    public function account_ledgers()
    {
        return $this->hasMany(AccountLedger::class);
    }
}
