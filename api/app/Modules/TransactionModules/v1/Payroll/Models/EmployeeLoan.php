<?php

namespace App\Modules\TransactionModules\v1\Payroll\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['company_id', 'employee_id', 'loan_ledger_id', 'principal_amount', 'emi_amount', 'balance_amount', 'start_period', 'status'])]
#[Hidden([])]
class EmployeeLoan extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'employee_loans';
}
