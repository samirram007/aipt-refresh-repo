<?php

namespace App\Modules\CentralModule\v1\Company\Models;

use App\Modules\BaseModules\v1\User\Models\User;
use App\Modules\CentralModule\v1\Platform\Models\TenantDomain;
use App\Modules\CentralModule\v1\Platform\Models\TenantUser;
use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A tenant tenant. Its records live in the central `companies` table,
 * which stores the tenant root (database name, schema and plan).
 */
#[Fillable([
    'tenant_id',
    'name',
    'code',
    'slug',
    'subdomain',
    'schema_name',
    'tenant_database',
    'fiscal_year',
    'plan',
    'status',
    'owner_name',
    'owner_email',
    'mailing_name',
    'phone_no',
    'mobile_no',
    'email',
    'website',
    'company_type_id',
    'currency_id',
    'settings',
    'limits',
    'trial_ends_at',
    'is_group_company',
])]
class Company extends CentralBaseModel
{
    use HasUuids, SoftDeletes;

    protected $table = 'companies';

    protected function casts(): array
    {
        return [
            'fiscal_year' => 'integer',
            'is_group_company' => 'boolean',
            'settings' => 'array',
            'limits' => 'array',
            'trial_ends_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function domains(): HasMany
    {
        return $this->hasMany(TenantDomain::class, 'tenant_id');
    }

    public function companies(): HasMany
    {
        return $this->hasMany(PlatformCompany::class, 'company_id');
    }

    public function modules(): HasManyThrough
    {
        return $this->hasManyThrough(CompanyModule::class, PlatformCompany::class, 'company_id', 'company_id', 'id', 'id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'tenant_id');
    }

    public function tenantUsers(): HasMany
    {
        return $this->hasMany(TenantUser::class, 'tenant_id');
    }
}
