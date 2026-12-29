<?php

namespace App\Modules\CentralModule\v1\Company\Models;

use App\Services\TenantDatabaseManager;
use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

/**
 * Maps a company fiscal year to the schema that holds its transactions.
 */
#[Fillable([
    'tenant_id',
    'company_id',
    'company_database_connection_id',
    'fiscal_year_id',
    'name',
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

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function getSchemaNameAttribute(): ?string
    {
        if (! $this->fiscal_year_id) {
            return null;
        }

        try {
            $connection = CompanyDatabaseConnection::query()->where('company_id', $this->company_id)->first();
            if (! $connection) {
                return null;
            }

            app(TenantDatabaseManager::class)->configureConnection($connection->database_name, 'public', $connection);

            return DB::connection('tenant')
                ->table('fiscal_years')
                ->where('id', $this->fiscal_year_id)
                ->value('schema_name');
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function databaseConnection(): BelongsTo
    {
        return $this->belongsTo(CompanyDatabaseConnection::class, 'company_database_connection_id');
    }
}
