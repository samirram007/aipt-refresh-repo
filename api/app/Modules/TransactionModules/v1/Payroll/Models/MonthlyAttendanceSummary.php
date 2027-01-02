<?php

namespace App\Modules\TransactionModules\v1\Payroll\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['company_id', 'employee_id', 'pay_period', 'calendar_days', 'paid_days', 'lop_days', 'overtime_hours', 'is_locked'])]
#[Hidden([])]
class MonthlyAttendanceSummary extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'monthly_attendance_summaries';

    protected function casts(): array
    {
        return ['is_locked' => 'boolean'];
    }
}
