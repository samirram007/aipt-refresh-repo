<?php

namespace App\Modules\TransactionModules\v1\Distribution\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'account_ledger_id', 'price_list_id', 'territory_id', 'salesperson_id', 'beat_day',
    'credit_limit', 'credit_days', 'block_on_credit_exceed',
])]
#[Hidden([])]
class PartyDistributionProfile extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'party_distribution_profiles';

    protected function casts(): array
    {
        return ['block_on_credit_exceed' => 'boolean'];
    }
}
