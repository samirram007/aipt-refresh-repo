<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        if (Schema::hasTable('departments')) {
            Schema::table('departments', function (Blueprint $table) {
                if (! Schema::hasColumn('departments', 'company_id')) {
                    $table->uuid('company_id')->nullable();
                }
                if (! Schema::hasColumn('departments', 'cost_center_id')) {
                    $table->uuid('cost_center_id')->nullable();
                }
                if (! Schema::hasColumn('departments', 'created_by')) {
                    $table->uuid('created_by')->nullable();
                }
                if (! Schema::hasColumn('departments', 'updated_by')) {
                    $table->uuid('updated_by')->nullable();
                }
            });
        }

        if (Schema::hasTable('employees')) {
            Schema::table('employees', function (Blueprint $table) {
                $columns = [
                    'company_id' => fn (Blueprint $t) => $t->uuid('company_id')->nullable(),
                    'employee_code' => fn (Blueprint $t) => $t->string('employee_code')->nullable(),
                    'user_id' => fn (Blueprint $t) => $t->uuid('user_id')->nullable(),
                    'account_ledger_id' => fn (Blueprint $t) => $t->uuid('account_ledger_id')->nullable(),
                    'first_name' => fn (Blueprint $t) => $t->string('first_name')->nullable(),
                    'last_name' => fn (Blueprint $t) => $t->string('last_name')->nullable(),
                    'date_of_joining' => fn (Blueprint $t) => $t->date('date_of_joining')->nullable(),
                    'date_of_exit' => fn (Blueprint $t) => $t->date('date_of_exit')->nullable(),
                    'work_state' => fn (Blueprint $t) => $t->string('work_state')->nullable(),
                    'uan' => fn (Blueprint $t) => $t->string('uan')->nullable(),
                    'pf_number' => fn (Blueprint $t) => $t->string('pf_number')->nullable(),
                    'esi_number' => fn (Blueprint $t) => $t->string('esi_number')->nullable(),
                    'bank_account_no' => fn (Blueprint $t) => $t->string('bank_account_no')->nullable(),
                    'ifsc_code' => fn (Blueprint $t) => $t->string('ifsc_code')->nullable(),
                    'bank_name' => fn (Blueprint $t) => $t->string('bank_name')->nullable(),
                    'created_by' => fn (Blueprint $t) => $t->uuid('created_by')->nullable(),
                    'updated_by' => fn (Blueprint $t) => $t->uuid('updated_by')->nullable(),
                ];
                foreach ($columns as $column => $definition) {
                    if (! Schema::hasColumn('employees', $column)) {
                        $definition($table);
                    }
                }
                if (! Schema::hasColumn('employees', 'is_pf_applicable')) {
                    $table->boolean('is_pf_applicable')->default(true);
                }
                if (! Schema::hasColumn('employees', 'is_esi_applicable')) {
                    $table->boolean('is_esi_applicable')->default(true);
                }
                if (! Schema::hasColumn('employees', 'is_pt_applicable')) {
                    $table->boolean('is_pt_applicable')->default(true);
                }
                if (! Schema::hasColumn('employees', 'tax_regime')) {
                    $table->string('tax_regime')->default('NEW');
                }
            });
        }
    }

    public function down(): void {}
};
