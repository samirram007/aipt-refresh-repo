<?php

namespace App\Modules\TenantModules\v1\AccountNature\Models;

use App\Modules\TenantModules\v1\AccountGroup\Models\AccountGroup;
use App\Modules\TenantModules\v1\AccountLedger\Models\AccountLedger;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[Fillable([
    'name',
    'code',
    'description',
    'status',
    'icon',
    'accounting_effect',

])]
#[Hidden([])]
class AccountNature extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'account_natures';

    protected function casts(): array
    {
        return [
            'accounting_effect' => 'string',
        ];
    }

    public function account_groups(): HasMany
    {
        return $this->hasMany(AccountGroup::class);
    }

    public function account_ledgers(): HasManyThrough
    {
        return $this->hasManyThrough(AccountLedger::class, AccountGroup::class);

    }
}
