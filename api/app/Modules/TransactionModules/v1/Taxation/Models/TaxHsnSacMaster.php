<?php

namespace App\Modules\TransactionModules\v1\Taxation\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['company_id', 'code', 'code_type', 'description', 'is_active'])]
#[Hidden([])]
class TaxHsnSacMaster extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'tax_hsn_sac_masters';

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
