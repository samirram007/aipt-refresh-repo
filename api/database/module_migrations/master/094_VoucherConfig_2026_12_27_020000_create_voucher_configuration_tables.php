<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        if (! Schema::hasTable('voucher_classification_groups')) {
            Schema::create('voucher_classification_groups', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('code')->unique();
                $table->string('name');
                $table->string('description')->nullable();
                $table->string('icon')->nullable();
                $table->string('status')->default('active');
                $table->timestamps();
            });
        }

        $groups = [
            ['accounting', 'Accounting', 'book'],
            ['inventory', 'Inventory', 'boxes'],
            ['orders', 'Orders', 'clipboard'],
            ['payroll', 'Payroll', 'users'],
        ];

        foreach ($groups as $index => [$code, $name, $icon]) {
            DB::table('voucher_classification_groups')->insertOrIgnore([
                'id' => sprintf('00000000-0000-4000-8000-%012d', $index + 1),
                'code' => $code,
                'name' => $name,
                'icon' => $icon,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if (! Schema::hasTable('voucher_type_overrides')) {
            Schema::create('voucher_type_overrides', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable()->index();
                $table->uuid('voucher_type_id')->index();
                $table->string('name');
                $table->string('code')->nullable();
                $table->string('description')->nullable();
                $table->json('settings')->nullable();
                $table->string('status')->default('active');
                $table->timestamps();
                $table->unique(['company_id', 'voucher_type_id']);
            });
        }

        if (! Schema::hasTable('voucher_classes')) {
            Schema::create('voucher_classes', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable()->index();
                $table->uuid('voucher_type_id')->index();
                $table->string('name');
                $table->string('code');
                $table->string('description')->nullable();
                $table->boolean('is_default')->default(false);
                $table->string('status')->default('active');
                $table->json('capabilities')->nullable();
                $table->timestamps();
                $table->unique(['company_id', 'voucher_type_id', 'code']);
                $table->foreign('voucher_type_id')->references('id')->on('voucher_types')->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('voucher_class_versions')) {
            Schema::create('voucher_class_versions', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('voucher_class_id')->index();
                $table->unsignedInteger('version');
                $table->string('status')->default('draft');
                $table->json('configuration');
                $table->json('validation_errors')->nullable();
                $table->timestamp('published_at')->nullable();
                $table->uuid('published_by')->nullable();
                $table->uuid('created_by')->nullable();
                $table->timestamps();
                $table->unique(['voucher_class_id', 'version']);
                $table->index(['voucher_class_id', 'status']);
                $table->foreign('voucher_class_id')->references('id')->on('voucher_classes')->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('voucher_numbering_policies')) {
            Schema::create('voucher_numbering_policies', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('voucher_class_id')->unique();
                $table->string('numbering_method')->default('automatic');
                $table->string('reset_frequency')->default('financial_year');
                $table->uuid('default_series_id')->nullable();
                $table->boolean('allow_manual_override')->default(false);
                $table->boolean('allow_backdated_entry')->default(true);
                $table->string('allocation_stage')->default('on_save');
                $table->string('gap_policy')->default('allow');
                $table->string('duplicate_policy')->default('deny');
                $table->json('numbering_scope')->nullable();
                $table->string('status')->default('active');
                $table->timestamps();
                $table->foreign('voucher_class_id')->references('id')->on('voucher_classes')->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('voucher_numbering_series')) {
            Schema::create('voucher_numbering_series', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('voucher_class_id')->index();
                $table->string('series_code');
                $table->string('prefix')->nullable();
                $table->string('suffix')->nullable();
                $table->unsignedInteger('starting_number')->default(1);
                $table->unsignedInteger('minimum_digits')->default(5);
                $table->string('reset_frequency')->default('financial_year');
                $table->uuid('branch_id')->nullable()->index();
                $table->uuid('fiscal_year_id')->nullable()->index();
                $table->date('active_from')->nullable();
                $table->date('active_to')->nullable();
                $table->integer('priority')->default(100);
                $table->boolean('is_default')->default(false);
                $table->string('status')->default('active');
                $table->timestamps();
                $table->unique(['voucher_class_id', 'series_code']);
                $table->foreign('voucher_class_id')->references('id')->on('voucher_classes')->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('voucher_number_sequences')) {
            Schema::create('voucher_number_sequences', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('series_id')->index();
                $table->string('scope_key');
                $table->unsignedBigInteger('current_number')->default(0);
                $table->timestamps();
                $table->unique(['series_id', 'scope_key']);
                $table->foreign('series_id')->references('id')->on('voucher_numbering_series')->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('voucher_number_allocations')) {
            Schema::create('voucher_number_allocations', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('series_id')->index();
                $table->uuid('sequence_id')->index();
                $table->string('scope_key');
                $table->uuid('voucher_id')->nullable()->index();
                $table->string('allocated_number');
                $table->unsignedBigInteger('previous_number')->default(0);
                $table->unsignedBigInteger('new_number');
                $table->boolean('is_manual')->default(false);
                $table->string('reason')->nullable();
                $table->uuid('allocated_by')->nullable();
                $table->timestamp('allocated_at');
                $table->string('status')->default('allocated');
                $table->timestamps();
                $table->unique(['series_id', 'scope_key', 'allocated_number']);
                $table->foreign('series_id')->references('id')->on('voucher_numbering_series')->cascadeOnDelete();
                $table->foreign('sequence_id')->references('id')->on('voucher_number_sequences')->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('voucher_configuration_audit_logs')) {
            Schema::create('voucher_configuration_audit_logs', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('voucher_class_id')->nullable()->index();
                $table->uuid('version_id')->nullable()->index();
                $table->string('action');
                $table->uuid('user_id')->nullable();
                $table->json('changes')->nullable();
                $table->foreign('voucher_class_id')->references('id')->on('voucher_classes')->nullOnDelete();
                $table->foreign('version_id')->references('id')->on('voucher_class_versions')->nullOnDelete();
                $table->timestamp('created_at')->nullable();
            });
        }

        if (! Schema::hasTable('voucher_numbering_audit_logs')) {
            Schema::create('voucher_numbering_audit_logs', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('allocation_id')->nullable()->index();
                $table->uuid('series_id')->nullable()->index();
                $table->string('action');
                $table->uuid('user_id')->nullable();
                $table->json('details')->nullable();
                $table->timestamp('created_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach ([
            'voucher_numbering_audit_logs',
            'voucher_configuration_audit_logs',
            'voucher_number_allocations',
            'voucher_number_sequences',
            'voucher_numbering_series',
            'voucher_numbering_policies',
            'voucher_class_versions',
            'voucher_classes',
            'voucher_type_overrides',
            'voucher_classification_groups',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
