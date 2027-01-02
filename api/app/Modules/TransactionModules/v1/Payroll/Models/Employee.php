<?php

namespace App\Modules\TransactionModules\v1\Payroll\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'company_id', 'employee_code', 'user_id', 'account_ledger_id', 'department_id', 'designation_id',
    'first_name', 'last_name', 'date_of_joining', 'date_of_exit', 'work_state', 'pan', 'uan', 'pf_number',
    'esi_number', 'bank_account_no', 'ifsc_code', 'bank_name', 'is_pf_applicable', 'is_esi_applicable',
    'is_pt_applicable', 'tax_regime', 'status',
])]
#[Hidden([])]
class Employee extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'employees';

    protected static function boot()
    {
        parent::boot();

        static::creating(function (Employee $employee) {
            $fullName = trim((string) ($employee->first_name ?? '').' '.($employee->last_name ?? ''));
            if (empty($employee->getAttribute('name')) && $fullName !== '') {
                $employee->setAttribute('name', $fullName);
            }
            if (empty($employee->employee_code)) {
                $employee->employee_code = $employee->getAttribute('code') ?: 'EMP-'.substr((string) $employee->getKey(), 0, 8);
            }
            if (empty($employee->getAttribute('code'))) {
                $employee->setAttribute('code', $employee->employee_code);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'date_of_joining' => 'date',
            'date_of_exit' => 'date',
            'is_pf_applicable' => 'boolean',
            'is_esi_applicable' => 'boolean',
            'is_pt_applicable' => 'boolean',
        ];
    }
}
