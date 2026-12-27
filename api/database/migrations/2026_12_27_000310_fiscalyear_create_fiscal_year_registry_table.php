<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Module group: Fiscal year registry.
 * Connection: central.
 */
return new class extends Migration
{
    protected $connection = 'central';

    public function up(): void
    {
        $schema = Schema::connection('central');

        if ($schema->hasTable('fiscal_year_registry')) {
            return;
        }

        $schema->create('fiscal_year_registry', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->uuid('company_id')->index();
            $table->uuid('company_database_connection_id')->nullable()->index();
            $table->uuid('fiscal_year_id')->nullable()->index();
            $table->string('name');
            $table->string('schema_name');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status')->default('open');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('company_id')->references('id')->on('platform_companies')->onDelete('cascade');
            $table->unique(['company_id', 'schema_name']);
            $table->index(['company_id', 'status', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::connection('central')->dropIfExists('fiscal_year_registry');
    }
};
