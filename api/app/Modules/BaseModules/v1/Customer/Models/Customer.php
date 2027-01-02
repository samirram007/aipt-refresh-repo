<?php

namespace App\Modules\BaseModules\v1\Customer\Models;

use App\Modules\BaseModules\v1\AccountLedger\Models\AccountLedger;
use App\Modules\BaseModules\v1\Address\Models\Address;
use App\Modules\BaseModules\v1\User\Models\UserAccount;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'name',
    'code',
    'description',
    'status',

])]
#[Hidden([])]
class Customer extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'customers';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->morphOne(UserAccount::class, 'userable');
    }

    public function addresses()
    {
        return $this->morphMany(Address::class, 'addressable');
    }

    public function account_ledger()
    {
        return $this->morphOne(AccountLedger::class, 'ledgerable');
    }
}
