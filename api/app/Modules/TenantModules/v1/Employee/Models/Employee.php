<?php

namespace App\Modules\TenantModules\v1\Employee\Models;

use App\Modules\TenantModules\v1\AccountLedger\Models\AccountLedger;
use App\Modules\TenantModules\v1\Address\Models\Address;
use App\Modules\TenantModules\v1\Department\Models\Department;
use App\Modules\TenantModules\v1\Designation\Models\Designation;
use App\Modules\TenantModules\v1\EmployeeGroup\Models\EmployeeGroup;
use App\Modules\TenantModules\v1\Grade\Models\Grade;
use App\Modules\TenantModules\v1\Shift\Models\Shift;
use App\Modules\TenantModules\v1\User\Models\UserAccount;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

#[Fillable([
    'name',
    'code',
    'dob',
    'doj',
    'email',
    'contact_no',
    'education',
    'pan',
    'department_id',
    'designation_id',
    'employee_group_id',
    'shift_id',
    'grade_id',
    'status',
    'image',

])]
#[Hidden([])]
class Employee extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'employees';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'dob' => 'date',
            'doj' => 'date',
        ];
    }

    public static function getUniqueCode(): string
    {
        $prefix = 'EMP';
        $padding = 6; // total digits

        // Get the last code (sorted by numeric part)
        $lastCode = self::where('code', 'LIKE', "{$prefix}-%")
            ->orderBy('code', 'desc')
            ->value('code');

        if ($lastCode) {
            // Extract numeric part
            $lastNumber = (int) str_replace($prefix.'-', '', $lastCode);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        // Pad with leading zeros (EMP-000001)
        $newCode = sprintf("%s-%0{$padding}d", $prefix, $nextNumber);

        return $newCode;
    }

    public function user()
    {
        return $this->morphOne(UserAccount::class, 'userable');
    }

    public function account_ledger(): MorphOne
    {
        return $this->morphOne(AccountLedger::class, 'ledgerable');
    }

    public function address(): MorphOne
    {
        return $this->morphOne(Address::class, 'addressable');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function designation(): BelongsTo
    {
        return $this->belongsTo(Designation::class, 'designation_id', 'id');
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class, 'shift_id', 'id');
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class, 'grade_id', 'id');
    }

    public function employee_group(): BelongsTo
    {
        return $this->belongsTo(EmployeeGroup::class, 'employee_group_id', 'id');
    }
}
