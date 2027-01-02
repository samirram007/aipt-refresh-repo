<?php

namespace App\Modules\TransactionModules\v1\Payroll\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['company_id', 'name', 'code', 'status', 'cost_center_id'])]
#[Hidden([])]
class Department extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'departments';

    protected static function boot()
    {
        parent::boot();

        static::creating(function (Department $department) {
            if (empty($department->code)) {
                $department->code = 'DEPT-'.strtoupper(substr((string) $department->getKey(), 0, 8));
            }
        });
    }
}
