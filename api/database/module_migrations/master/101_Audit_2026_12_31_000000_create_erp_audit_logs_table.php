<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        if (! Schema::hasTable('erp_audit_logs')) {
            Schema::create('erp_audit_logs', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->string('module', 30);
                $table->string('entity_type', 50);
                $table->uuid('entity_id');
                $table->string('reference_key', 50)->nullable();
                $table->string('action', 50);
                $table->uuid('performed_by');
                $table->timestamp('performed_at')->useCurrent();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->text('reason')->nullable();
                $table->json('old_values')->nullable();
                $table->json('new_values')->nullable();
                $table->timestamps();
                $table->blamable();
                $table->index(['company_id', 'module', 'entity_type', 'entity_id']);
                $table->index(['company_id', 'reference_key', 'performed_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('erp_audit_logs');
    }
};
