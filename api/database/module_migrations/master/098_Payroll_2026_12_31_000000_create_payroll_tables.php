<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        if (! Schema::hasTable('departments')) {
            Schema::create('departments', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->string('name');
                $table->uuid('cost_center_id')->nullable();
                $table->timestamps();
                $table->blamable();
                $table->unique(['company_id', 'name']);
            });
        }

        if (! Schema::hasTable('designations')) {
            Schema::create('designations', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->string('name');
                $table->timestamps();
                $table->blamable();
                $table->unique(['company_id', 'name']);
            });
        }

        if (! Schema::hasTable('employees')) {
            Schema::create('employees', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->string('employee_code');
                $table->uuid('user_id')->nullable();
                $table->uuid('account_ledger_id')->nullable();
                $table->uuid('department_id')->nullable();
                $table->uuid('designation_id')->nullable();
                $table->string('first_name');
                $table->string('last_name')->nullable();
                $table->date('date_of_joining')->nullable();
                $table->date('date_of_exit')->nullable();
                $table->string('work_state')->nullable();
                $table->string('pan')->nullable();
                $table->string('uan')->nullable();
                $table->string('pf_number')->nullable();
                $table->string('esi_number')->nullable();
                $table->string('bank_account_no')->nullable();
                $table->string('ifsc_code')->nullable();
                $table->string('bank_name')->nullable();
                $table->boolean('is_pf_applicable')->default(true);
                $table->boolean('is_esi_applicable')->default(true);
                $table->boolean('is_pt_applicable')->default(true);
                $table->string('tax_regime')->default('NEW');
                $table->string('status')->default('ACTIVE');
                $table->timestamps();
                $table->blamable();
                $table->unique(['company_id', 'employee_code']);
            });
        }

        if (! Schema::hasTable('pay_heads')) {
            Schema::create('pay_heads', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->string('name');
                $table->string('code');
                $table->string('pay_head_type');
                $table->string('calculation_type');
                $table->text('formula_expression')->nullable();
                $table->boolean('is_pf_wage')->default(false);
                $table->boolean('is_esi_wage')->default(false);
                $table->boolean('is_pt_wage')->default(false);
                $table->boolean('is_taxable')->default(true);
                $table->uuid('debit_ledger_id')->nullable();
                $table->uuid('credit_ledger_id')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->blamable();
                $table->unique(['company_id', 'code']);
            });
        }

        if (! Schema::hasTable('employee_salary_structures')) {
            Schema::create('employee_salary_structures', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('employee_id');
                $table->date('effective_from');
                $table->decimal('ctc_monthly', 15, 2)->default(0);
                $table->text('remarks')->nullable();
                $table->timestamps();
                $table->blamable();
                $table->unique(['employee_id', 'effective_from']);
            });
        }

        if (! Schema::hasTable('employee_salary_structure_items')) {
            Schema::create('employee_salary_structure_items', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('structure_id');
                $table->uuid('pay_head_id');
                $table->decimal('amount_or_rate', 15, 4)->default(0);
                $table->text('override_formula')->nullable();
                $table->timestamps();
                $table->blamable();
                $table->unique(['structure_id', 'pay_head_id']);
            });
        }

        if (! Schema::hasTable('attendance_types')) {
            Schema::create('attendance_types', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->string('name');
                $table->string('code');
                $table->string('attendance_category');
                $table->string('unit');
                $table->decimal('pay_multiplier', 5, 2)->default(1);
                $table->timestamps();
                $table->blamable();
                $table->unique(['company_id', 'code']);
            });
        }

        if (! Schema::hasTable('monthly_attendance_summaries')) {
            Schema::create('monthly_attendance_summaries', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->uuid('employee_id');
                $table->string('pay_period');
                $table->decimal('calendar_days', 5, 2)->default(0);
                $table->decimal('paid_days', 5, 2)->default(0);
                $table->decimal('lop_days', 5, 2)->default(0);
                $table->decimal('overtime_hours', 7, 2)->default(0);
                $table->boolean('is_locked')->default(false);
                $table->timestamps();
                $table->blamable();
                $table->unique(['employee_id', 'pay_period']);
            });
        }

        if (! Schema::hasTable('statutory_tax_slabs')) {
            Schema::create('statutory_tax_slabs', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->string('tax_type');
                $table->string('state_name')->nullable();
                $table->date('effective_from');
                $table->decimal('min_amount', 15, 2)->default(0);
                $table->decimal('max_amount', 15, 2)->nullable();
                $table->decimal('tax_rate_percent', 6, 4)->default(0);
                $table->decimal('flat_tax_amount', 15, 2)->default(0);
                $table->decimal('wage_ceiling', 15, 2)->nullable();
                $table->timestamps();
                $table->blamable();
            });
        }

        if (! Schema::hasTable('employee_loans')) {
            Schema::create('employee_loans', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->uuid('employee_id');
                $table->uuid('loan_ledger_id')->nullable();
                $table->decimal('principal_amount', 15, 2)->default(0);
                $table->decimal('emi_amount', 15, 2)->default(0);
                $table->decimal('balance_amount', 15, 2)->default(0);
                $table->string('start_period');
                $table->string('status')->default('ACTIVE');
                $table->timestamps();
                $table->blamable();
            });
        }

        if (! Schema::hasTable('payroll_runs')) {
            Schema::create('payroll_runs', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->string('pay_period');
                $table->date('period_start_date')->nullable();
                $table->date('period_end_date')->nullable();
                $table->string('status')->default('DRAFT');
                $table->decimal('total_gross', 15, 2)->default(0);
                $table->decimal('total_deductions', 15, 2)->default(0);
                $table->decimal('total_net_pay', 15, 2)->default(0);
                $table->decimal('total_employer_contrib', 15, 2)->default(0);
                $table->uuid('payroll_voucher_id')->nullable();
                $table->uuid('payment_voucher_id')->nullable();
                $table->uuid('processed_by')->nullable();
                $table->timestamp('processed_at')->nullable();
                $table->uuid('approved_by')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->uuid('finalized_by')->nullable();
                $table->timestamp('finalized_at')->nullable();
                $table->uuid('voided_by')->nullable();
                $table->timestamp('voided_at')->nullable();
                $table->text('void_reason')->nullable();
                $table->timestamps();
                $table->blamable();
                $table->unique(['company_id', 'pay_period']);
            });
        }

        if (! Schema::hasTable('payslips')) {
            Schema::create('payslips', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('payroll_run_id');
                $table->uuid('employee_id');
                $table->decimal('paid_days', 5, 2)->default(0);
                $table->decimal('lop_days', 5, 2)->default(0);
                $table->decimal('gross_earnings', 15, 2)->default(0);
                $table->decimal('total_deductions', 15, 2)->default(0);
                $table->decimal('net_pay', 15, 2)->default(0);
                $table->decimal('employer_contributions', 15, 2)->default(0);
                $table->string('payment_status')->default('UNPAID');
                $table->uuid('disbursed_by')->nullable();
                $table->timestamp('disbursed_at')->nullable();
                $table->uuid('disbursement_voucher_id')->nullable();
                $table->timestamps();
                $table->blamable();
                $table->unique(['payroll_run_id', 'employee_id']);
            });
        }

        if (! Schema::hasTable('payslip_items')) {
            Schema::create('payslip_items', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('payslip_id');
                $table->uuid('pay_head_id');
                $table->string('pay_head_type')->nullable();
                $table->decimal('computed_amount', 15, 2)->default(0);
                $table->timestamps();
                $table->blamable();
            });
        }
    }

    public function down(): void
    {
        foreach (['payslip_items', 'payslips', 'payroll_runs', 'employee_loans', 'statutory_tax_slabs', 'monthly_attendance_summaries', 'attendance_types', 'employee_salary_structure_items', 'employee_salary_structures', 'pay_heads', 'employees', 'designations', 'departments'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
