<?php

namespace App\Modules\CentralModule\v1\Company\Models;

use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'tenant_id',
    'company_id',
    'connection_name',
    'database_name',
    'host',
    'port',
    'username',
    'password',
    'schema_name',
    'is_primary',
    'is_active',
    'last_verified_at',
])]
class CompanyDatabaseConnection extends CentralBaseModel
{
    use HasUuids;

    protected $table = 'company_database_connections';

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'port' => 'integer',
            'is_primary' => 'boolean',
            'is_active' => 'boolean',
            'last_verified_at' => 'datetime',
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
}
