<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'central';

    public function up(): void
    {
        $schema = Schema::connection('central');
        $indexes = collect($schema->getIndexes('companies'));

        $hasGlobalNameUnique = $indexes->contains(
            fn (array $index) => ! empty($index['unique']) && array_values($index['columns']) === ['name']
        );

        if ($hasGlobalNameUnique) {
            $schema->table('companies', function (Blueprint $table) {
                $table->dropUnique(['name']);
            });
        }

        $hasTenantNameUnique = $indexes->contains(
            fn (array $index) => ! empty($index['unique']) && array_values($index['columns']) === ['tenant_id', 'name']
        );

        if (! $hasTenantNameUnique) {
            $schema->table('companies', function (Blueprint $table) {
                $table->unique(['tenant_id', 'name']);
            });
        }

        $hasDatabaseUnique = $indexes->contains(
            fn (array $index) => ! empty($index['unique']) && array_values($index['columns']) === ['database_name']
        );

        if (! $hasDatabaseUnique) {
            $schema->table('companies', function (Blueprint $table) {
                $table->unique('database_name');
            });
        }
    }

    public function down(): void
    {
        $schema = Schema::connection('central');

        $schema->table('companies', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'name']);
            $table->dropUnique(['database_name']);
            $table->unique('name');
        });
    }
};
