<?php

namespace App\Modules\CentralModule\v1\Company\Models;

use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * A company inside a tenant tenant. Each company has its own database
 * connection and its own fiscal-year schemas.
 */
#[Fillable([
    'company_id',
    'name',
    'code',
    'domain',
    'currency',
    'is_active',
])]
class PlatformCompany extends CentralBaseModel
{
    use HasUuids;

    protected $table = 'platform_companies';

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function databaseConnection(): HasOne
    {
        return $this->hasOne(CompanyDatabaseConnection::class, 'company_id');
    }

    public function fiscalYears(): HasMany
    {
        return $this->hasMany(FiscalYearRegistry::class, 'company_id');
    }
}
