<?php

namespace App\Modules\CentralModule\v1\Company\Models;

use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Maps a company fiscal year to the schema that holds its transactions.
 */
#[Fillable([
    'tenant_id',
    'company_id',
    'company_database_connection_id',
    'fiscal_year_id',
    'name',
    'schema_name',
    'start_date',
    'end_date',
    'status',
    'is_active',
])]
class FiscalYearRegistry extends CentralBaseModel
{
    use HasUuids;

    protected $table = 'fiscal_year_registry';

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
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

    public function databaseConnection(): BelongsTo
    {
        return $this->belongsTo(CompanyDatabaseConnection::class, 'company_database_connection_id');
    }
}
