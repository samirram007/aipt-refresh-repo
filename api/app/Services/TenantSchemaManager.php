<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Creates and migrates fiscal-year schemas inside the currently selected
 * company database.
 */
class TenantSchemaManager
{
    public function schemaNameFor(string $startDate, string $endDate): string
    {
        $startYear = (int) date('Y', strtotime($startDate));
        $endYear = (int) date('Y', strtotime($endDate));

        if ($endYear <= $startYear) {
            $endYear = $startYear + 1;
        }

        return sprintf('fy_%d_%02d', $startYear, $endYear % 100);
    }

    public function uniqueSchemaName(string $companyId, string $base): string
    {
        $base = substr($base, 0, 55);
        $candidate = $base;
        $counter = 1;

        while (DB::connection('company')->table('fiscal_years')->where('company_id', $companyId)->where('schema_name', $candidate)->exists()) {
            $counter++;
            $candidate = substr($base, 0, 55).'_'.$counter;
        }

        return $candidate;
    }

    public function assertValidSchema(string $schema): void
    {
        if (! preg_match('/^[a-z][a-z0-9_]{0,62}$/', $schema)) {
            throw new RuntimeException('Invalid PostgreSQL schema name.');
        }
    }

    public function createSchemaAndMigrate(string $schema): void
    {
        $this->assertValidSchema($schema);

        $driver = config('database.connections.company.driver');

        if ($driver === 'pgsql') {
            $previous = (string) config('database.connections.company.search_path', 'public');

            $connection = DB::connection('company');
            $connection->statement('CREATE SCHEMA IF NOT EXISTS "'.$schema.'"');

            Config::set('database.connections.company.search_path', $schema.', public');
            DB::purge('company');

            try {
                $this->runFiscalMigrations();
            } finally {
                Config::set('database.connections.company.search_path', $previous);
                DB::purge('company');
            }

            return;
        }

        $this->runFiscalMigrations();
    }

    public function runFiscalMigrations(): void
    {
        $relativePath = 'database/module_migrations/fiscal';

        if (! is_dir(base_path($relativePath))) {
            throw new RuntimeException("Fiscal migration directory not found: {$relativePath}");
        }

        $exitCode = Artisan::call('migrate', [
            '--database' => 'company',
            '--path' => $relativePath,
            '--force' => true,
        ]);

        if ($exitCode !== 0) {
            throw new RuntimeException('Fiscal migrations failed: '.trim(Artisan::output()));
        }
    }
}
