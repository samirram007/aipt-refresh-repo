<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Module group: Application module features.
 * Connection: central.
 */
return new class extends Migration
{
    protected $connection = 'central';

    public function up(): void
    {
        $schema = Schema::connection('central');

        if ($schema->hasTable('app_module_features')) {
            return;
        }

        $schema->create('app_module_features', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('app_module_id');
            $table->string('name');
            $table->string('code')->unique();
            $table->string('description')->nullable();
            $table->string('status')->default('active');
            $table->string('action')->nullable();
            $table->timestamps();
            $table->unique(['app_module_id', 'code']);
            $table->unique(['app_module_id', 'name']);
            $table->foreign('app_module_id')->references('id')->on('app_modules')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::connection('central')->dropIfExists('app_module_features');
    }
};
