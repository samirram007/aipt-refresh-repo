<?php

namespace App\Modules\TransactionModules\v1\Payroll\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['employee_id', 'effective_from', 'ctc_monthly', 'remarks'])]
#[Hidden([])]
class EmployeeSalaryStructure extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'employee_salary_structures';

    protected function casts(): array
    {
        return ['effective_from' => 'date'];
    }

    public function items(): HasMany
    {
        return $this->hasMany(EmployeeSalaryStructureItem::class, 'structure_id');
    }
}
