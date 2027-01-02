<?php

namespace App\Modules\TransactionModules\v1\Taxation\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['company_id', 'tax_component', 'direction', 'rate_percent', 'account_ledger_id'])]
#[Hidden([])]
class TaxLedgerMapping extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'tax_ledger_mappings';
}
