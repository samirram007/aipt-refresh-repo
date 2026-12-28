<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Verifies that the module migrations create valid foreign keys and unique
 * constraints. It also checks that no foreign key points to a missing table.
 */
class MigrationConstraintTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Artisan::call('migrate', ['--database' => 'central', '--path' => 'database/migrations', '--force' => true]);
        Artisan::call('migrate', ['--database' => 'tenant', '--path' => 'database/module_migrations/master', '--force' => true]);
        Artisan::call('migrate', ['--database' => 'tenant', '--path' => 'database/module_migrations/fiscal', '--force' => true]);
    }

    public function test_central_foreign_keys_point_to_existing_tables_and_columns(): void
    {
        $this->assertForeignKeysValid('central', [
            'tenant_domains',
            'company_modules',
            'tenant_modules',
            'tenant_users',
            'platform_companies',
            'company_database_connections',
            'fiscal_year_registry',
        ]);
    }

    public function test_tenant_master_foreign_keys_point_to_existing_tables_and_columns(): void
    {
        $this->assertForeignKeysValid('tenant', [
            'voucher_classes',
            'voucher_class_versions',
            'voucher_numbering_policies',
            'voucher_numbering_series',
            'voucher_number_sequences',
            'voucher_number_allocations',
            'voucher_configuration_audit_logs',
            'voucher_numbering_audit_logs',
        ]);
    }

    public function test_required_unique_constraints_exist(): void
    {
        $this->assertUniqueIndex('central', 'company_modules', ['company_id', 'module']);
        $this->assertUniqueIndex('central', 'tenant_modules', ['company_id', 'module']);
        $this->assertUniqueIndex('central', 'platform_companies', ['company_id', 'code']);

        $this->assertUniqueIndex('tenant', 'voucher_classes', ['company_id', 'voucher_type_id', 'code']);
        $this->assertUniqueIndex('tenant', 'voucher_class_versions', ['voucher_class_id', 'version']);
        $this->assertUniqueIndex('tenant', 'voucher_numbering_series', ['voucher_class_id', 'series_code']);
        $this->assertUniqueIndex('tenant', 'voucher_number_sequences', ['series_id', 'scope_key']);
        $this->assertUniqueIndex('tenant', 'voucher_number_allocations', ['series_id', 'scope_key', 'allocated_number']);
    }

    public function test_no_foreign_key_references_the_removed_tenants_table(): void
    {
        $isSqlite = DB::connection('central')->getDriverName() === 'sqlite';

        $referenceTable = $isSqlite
            ? 'SELECT "table" FROM pragma_foreign_key_list(?)'
            : 'SELECT ccu.table_name AS "table" FROM information_schema.table_constraints tc JOIN information_schema.constraint_column_usage ccu ON ccu.constraint_name = tc.constraint_name WHERE tc.constraint_schema = current_schema() AND tc.constraint_type = \'FOREIGN KEY\'';

        $tables = ['tenant_domains', 'company_modules', 'tenant_modules', 'tenant_users', 'platform_companies'];

        foreach ($tables as $table) {
            if (! Schema::connection('central')->hasTable($table)) {
                continue;
            }

            $targets = $isSqlite
                ? array_column(DB::connection('central')->select($referenceTable, [$table]), 'table')
                : array_column(DB::connection('central')->select($referenceTable), 'table');

            $this->assertNotContains('tenants', $targets, "Foreign key on {$table} still points to tenants.");
        }
    }

    /**
     * @param  array<int, string>  $tables
     */
    private function assertForeignKeysValid(string $connection, array $tables): void
    {
        foreach ($tables as $table) {
            if (! Schema::connection($connection)->hasTable($table)) {
                continue;
            }

            foreach (Schema::connection($connection)->getForeignKeys($table) as $foreignKey) {
                $targetTable = $foreignKey['foreign_table'];
                $targetColumns = $foreignKey['foreign_columns'];

                $this->assertTrue(
                    Schema::connection($connection)->hasTable($targetTable),
                    "Foreign key {$foreignKey['name']} on {$table} points to missing table {$targetTable}.",
                );

                foreach ($targetColumns as $column) {
                    $this->assertTrue(
                        Schema::connection($connection)->hasColumn($targetTable, $column),
                        "Foreign key {$foreignKey['name']} on {$table} points to missing column {$targetTable}.{$column}.",
                    );
                }
            }
        }
    }

    /**
     * @param  array<int, string>  $columns
     */
    private function assertUniqueIndex(string $connection, string $table, array $columns): void
    {
        $this->assertTrue(Schema::connection($connection)->hasTable($table), "Missing table {$table}.");

        $found = collect(Schema::connection($connection)->getIndexes($table))
            ->contains(fn (array $index) => ! empty($index['unique'])
                && array_values($index['columns']) === array_values($columns));

        $this->assertTrue($found, "Missing unique index on {$table} (".implode(', ', $columns).').');
    }

    private function insertTenant(): string
    {
        $id = (string) Str::uuid7();

        DB::connection('central')->table('companies')->insert([
            'id' => $id,
            'name' => 'Constraint Org '.$id,
            'slug' => 'constraint-'.substr($id, -8),
            'subdomain' => 'constraint-'.substr($id, -8),
            'schema_name' => 'public',
            'tenant_database' => 'tenant_constraint',
            'plan' => 'starter',
            'status' => 'active',
            'fiscal_year' => 2026,
            'is_group_company' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $id;
    }

    private function insertPlatformCompany(string $tenantId): string
    {
        $id = (string) Str::uuid7();

        DB::connection('central')->table('platform_companies')->insert([
            'id' => $id,
            'company_id' => $tenantId,
            'name' => 'Constraint Company',
            'code' => 'CONST',
            'currency' => 'USD',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $id;
    }

    private function insertUser(string $tenantId): string
    {
        $id = (string) Str::uuid7();

        DB::connection('central')->table('tenant_users')->insert([
            'id' => $id,
            'tenant_id' => $tenantId,
            'name' => 'Constraint User',
            'email' => 'constraint-'.substr($id, -8).'@example.test',
            'password' => bcrypt('secret123'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $id;
    }
}
