<?php

namespace App\Modules\TenantModules\v1\LeaveType\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

#[Fillable(['name', 'code', 'description', 'status', 'icon'])]
class LeaveType extends TenantBaseModel
{
    use HasUuids;

    protected $table = 'leave_types';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
