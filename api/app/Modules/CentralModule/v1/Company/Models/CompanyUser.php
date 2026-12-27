<?php

namespace App\Modules\CentralModule\v1\Company\Models;

use App\Modules\TenantModules\v1\User\Models\User;
use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Grants a tenant user access to one company inside the tenant.
 */
#[Fillable([
    'tenant_id',
    'company_id',
    'user_id',
    'role',
    'is_default',
    'status',
])]
class CompanyUser extends CentralBaseModel
{
    use HasUuids;

    protected $table = 'company_users';

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'tenant_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(PlatformCompany::class, 'company_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
