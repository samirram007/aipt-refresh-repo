<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Module: platform / company applications.
 * Connection: central.
 */
return new class extends Migration
{
    protected $connection = 'central';

    public function up(): void
    {
        $schema = Schema::connection('central');

        if ($schema->hasTable('company_modules')) {
            return;
        }

        $schema->create('company_modules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->uuid('company_id')->index();
            $table->string('module');
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('company_id')->references('id')->on('platform_companies')->onDelete('cascade');
            $table->unique(['company_id', 'module']);
        });
    }

    public function down(): void
    {
        Schema::connection('central')->dropIfExists('company_modules');
    }
};
