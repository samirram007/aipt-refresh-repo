<?php

namespace App\Modules\TenantModules\v1\EmployeeGroup\Models;

use App\Modules\TenantModules\v1\Employee\Models\Employee;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'code',
    'description',
    'status',

])]
#[Hidden([])]
class EmployeeGroup extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'employee_groups';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'employee_group_id', 'id');

    }
}
