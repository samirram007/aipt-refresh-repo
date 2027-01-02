<?php

namespace App\Modules\CentralModule\v1\Company\Models;

use App\Modules\BaseModules\v1\User\Models\User;
use App\Modules\CentralModule\v1\CompanyType\Models\CompanyType;
use App\Modules\CentralModule\v1\Tenant\Models\Tenant;
use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
    'domain',
    'database_name',
    'schema_name',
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
    'cin_no',
    'tin_no',
    'tan_no',
    'gst_no',
    'pan_no',
    'logo',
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
            'is_group_company' => 'boolean',
            'settings' => 'array',
            'limits' => 'array',
            'trial_ends_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function companyType(): BelongsTo
    {
        return $this->belongsTo(CompanyType::class, 'company_type_id');
    }

    /**
     * Resolve a valid IANA timezone for this company. Falls back to legacy
     * settings values and then Asia/Kolkata.
     */
    public function resolvedTimezone(): string
    {
        $settings = is_array($this->settings) ? $this->settings : [];
        $timezone = trim((string) ($settings['timezone'] ?? ($settings['database_timezone'] ?? '')));

        if ($timezone === '' || ! in_array($timezone, timezone_identifiers_list(), true)) {
            return 'Asia/Kolkata';
        }

        return $timezone;
    }

    public function companyModules(): HasManyThrough
    {
        return $this->hasManyThrough(CompanyModule::class, Company::class, 'tenant_id', 'company_id', 'id', 'id');
    }

    public function modules(): HasManyThrough
    {
        return $this->companyModules();
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'domain', 'subdomain');
    }

    public function companies(): HasMany
    {
        return $this->hasMany(Company::class, 'tenant_id', 'id');
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }
}
