<?php

namespace App\Modules\TransactionModules\v1\Payroll\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['company_id', 'name', 'code', 'attendance_category', 'unit', 'pay_multiplier'])]
#[Hidden([])]
class AttendanceType extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'attendance_types';
}
