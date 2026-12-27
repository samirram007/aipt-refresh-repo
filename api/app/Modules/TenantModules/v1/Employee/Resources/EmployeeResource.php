<?php

namespace App\Modules\TenantModules\v1\Employee\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\AccountLedger\Resources\AccountLedgerResource;
use App\Modules\TenantModules\v1\Address\Resources\AddressResource;
use App\Modules\TenantModules\v1\Department\Resources\DepartmentResource;
use App\Modules\TenantModules\v1\Designation\Resources\DesignationResource;
use App\Modules\TenantModules\v1\EmployeeGroup\Resources\EmployeeGroupResource;
use App\Modules\TenantModules\v1\Grade\Resources\GradeResource;
use App\Modules\TenantModules\v1\Shift\Resources\ShiftResource;
use App\Modules\TenantModules\v1\User\Resources\UserResource;
use Illuminate\Http\Request;

class EmployeeResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'dob' => $this->dob,
            'doj' => $this->doj,
            'email' => $this->email,
            'contactNo' => $this->contact_no,
            'education' => $this->education,
            'pan' => $this->pan,
            'image' => $this->image,
            'status' => $this->status,
            'departmentId' => $this->department_id,
            'designationId' => $this->designation_id,
            'employeeGroupId' => $this->employee_group_id,
            'shiftId' => $this->shift_id,
            'gradeId' => $this->grade_id,
            'department' => DepartmentResource::make($this->whenLoaded('department')),
            'designation' => DesignationResource::make($this->whenLoaded('designation')),
            'employeeGroup' => EmployeeGroupResource::make($this->whenLoaded('employee_group')),
            'shift' => ShiftResource::make($this->whenLoaded('shift')),
            'grade' => GradeResource::make($this->whenLoaded('grade')),
            'address' => AddressResource::make($this->whenLoaded('address')),
            'user' => UserResource::make($this->whenLoaded('user')),
            'accountLedger' => AccountLedgerResource::make($this->whenLoaded('account_ledger')),

        ];
    }
}
