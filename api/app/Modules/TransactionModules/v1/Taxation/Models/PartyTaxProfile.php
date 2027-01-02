<?php

namespace App\Modules\TransactionModules\v1\Taxation\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'account_ledger_id', 'gst_registration_type', 'gstin', 'pan', 'state_code',
    'is_tds_applicable', 'default_tds_section_id', 'lower_deduction_cert_no', 'lower_deduction_rate',
    'lower_deduction_valid_to', 'is_tcs_applicable', 'default_tcs_section_id', 'is_transporter', 'transporter_id',
])]
#[Hidden([])]
class PartyTaxProfile extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'party_tax_profiles';

    protected function casts(): array
    {
        return [
            'is_tds_applicable' => 'boolean',
            'is_tcs_applicable' => 'boolean',
            'is_transporter' => 'boolean',
            'lower_deduction_valid_to' => 'date',
        ];
    }
}
