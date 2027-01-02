<?php

namespace App\Modules\TransactionModules\v1\Taxation\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'company_id', 'branch_id', 'gstin', 'state_code', 'registration_type', 'tan_number',
    'pan_number', 'einvoice_enabled', 'ewaybill_enabled', 'ewaybill_threshold', 'effective_from', 'is_active',
])]
#[Hidden([])]
class CompanyTaxRegistration extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'company_tax_registrations';

    protected function casts(): array
    {
        return [
            'einvoice_enabled' => 'boolean',
            'ewaybill_enabled' => 'boolean',
            'is_active' => 'boolean',
            'effective_from' => 'date',
        ];
    }
}
