<?php

namespace App\Modules\TransactionModules\v1\Payroll\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['structure_id', 'pay_head_id', 'amount_or_rate', 'override_formula'])]
#[Hidden([])]
class EmployeeSalaryStructureItem extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'employee_salary_structure_items';
}
