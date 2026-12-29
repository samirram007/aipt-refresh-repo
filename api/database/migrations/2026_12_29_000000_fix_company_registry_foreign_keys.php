<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    protected $connection = 'central';

    public function up(): void
    {
        if (DB::connection('central')->getDriverName() !== 'pgsql') {
            return;
        }

        DB::connection('central')->statement('DELETE FROM company_database_connections WHERE company_id NOT IN (SELECT id FROM companies)');
        DB::connection('central')->statement('DELETE FROM fiscal_year_registry WHERE company_id NOT IN (SELECT id FROM companies)');

        DB::connection('central')->statement('ALTER TABLE company_database_connections DROP CONSTRAINT IF EXISTS company_database_connections_company_id_foreign');
        DB::connection('central')->statement('ALTER TABLE company_database_connections ADD CONSTRAINT company_database_connections_company_id_foreign FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE');

        DB::connection('central')->statement('ALTER TABLE fiscal_year_registry DROP CONSTRAINT IF EXISTS fiscal_year_registry_company_id_foreign');
        DB::connection('central')->statement('ALTER TABLE fiscal_year_registry ADD CONSTRAINT fiscal_year_registry_company_id_foreign FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE');
    }

    public function down(): void
    {
        if (DB::connection('central')->getDriverName() !== 'pgsql') {
            return;
        }

        DB::connection('central')->statement('ALTER TABLE company_database_connections DROP CONSTRAINT IF EXISTS company_database_connections_company_id_foreign');
        DB::connection('central')->statement('ALTER TABLE company_database_connections ADD CONSTRAINT company_database_connections_company_id_foreign FOREIGN KEY (company_id) REFERENCES platform_companies(id) ON DELETE CASCADE');

        DB::connection('central')->statement('ALTER TABLE fiscal_year_registry DROP CONSTRAINT IF EXISTS fiscal_year_registry_company_id_foreign');
        DB::connection('central')->statement('ALTER TABLE fiscal_year_registry ADD CONSTRAINT fiscal_year_registry_company_id_foreign FOREIGN KEY (company_id) REFERENCES platform_companies(id) ON DELETE CASCADE');
    }
};
