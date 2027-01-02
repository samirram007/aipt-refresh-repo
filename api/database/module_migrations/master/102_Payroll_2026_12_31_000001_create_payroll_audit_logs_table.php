<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        if (! Schema::hasTable('payroll_audit_logs')) {
            Schema::create('payroll_audit_logs', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->string('entity_type', 50);
                $table->uuid('entity_id');
                $table->uuid('employee_id')->nullable();
                $table->string('pay_period', 7)->nullable();
                $table->string('action', 50);
                $table->uuid('performed_by');
                $table->timestamp('performed_at')->useCurrent();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->text('reason')->nullable();
                $table->json('old_values')->nullable();
                $table->json('new_values')->nullable();
                $table->timestamps();
                $table->index(['company_id', 'entity_type', 'entity_id'], 'idx_payroll_audit_entity');
                $table->index(['company_id', 'pay_period', 'performed_at'], 'idx_payroll_audit_period');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_audit_logs');
    }
};
