<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        if (! Schema::hasTable('voucher_classification_filters')) {
            Schema::create('voucher_classification_filters', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('voucher_classification_id');
                $table->string('filter_mode')->default('INCLUDE');
                $table->uuid('account_group_id')->nullable();
                $table->string('target_field')->default('PARTY_LEDGER');
                $table->timestamps();
                $table->foreign('voucher_classification_id')->references('id')->on('voucher_classifications')->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('voucher_classification_allocations')) {
            Schema::create('voucher_classification_allocations', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('voucher_classification_id');
                $table->uuid('account_ledger_id')->nullable();
                $table->decimal('allocation_percentage', 7, 4)->default(0);
                $table->string('rounding_method')->nullable();
                $table->decimal('rounding_limit', 10, 4)->nullable();
                $table->boolean('override_using_item_default')->default(false);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
                $table->foreign('voucher_classification_id')->references('id')->on('voucher_classifications')->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('voucher_classification_tax_rules')) {
            Schema::create('voucher_classification_tax_rules', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('voucher_classification_id');
                $table->uuid('account_ledger_id')->nullable();
                $table->string('calculation_type')->default('GST');
                $table->decimal('value_basis', 10, 4)->default(0);
                $table->string('rounding_method')->nullable();
                $table->decimal('rounding_limit', 10, 4)->nullable();
                $table->boolean('remove_if_zero')->default(false);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
                $table->foreign('voucher_classification_id')->references('id')->on('voucher_classifications')->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('voucher_classification_inventory_maps')) {
            Schema::create('voucher_classification_inventory_maps', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('voucher_classification_id');
                $table->string('movement_type')->default('out');
                $table->uuid('default_source_godown_id')->nullable();
                $table->uuid('default_target_godown_id')->nullable();
                $table->boolean('auto_create_stock_journal')->default(false);
                $table->timestamps();
                $table->foreign('voucher_classification_id')->references('id')->on('voucher_classifications')->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('voucher_classification_ui_configs')) {
            Schema::create('voucher_classification_ui_configs', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('voucher_classification_id');
                $table->boolean('is_pos_mode')->default(false);
                $table->boolean('show_dispatch_details')->default(false);
                $table->boolean('show_party_details')->default(true);
                $table->boolean('enable_narration')->default(true);
                $table->uuid('default_cash_ledger_id')->nullable();
                $table->uuid('default_bank_ledger_id')->nullable();
                $table->uuid('default_card_ledger_id')->nullable();
                $table->json('config_json')->nullable();
                $table->timestamps();
                $table->foreign('voucher_classification_id')->references('id')->on('voucher_classifications')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach ([
            'voucher_classification_ui_configs',
            'voucher_classification_inventory_maps',
            'voucher_classification_tax_rules',
            'voucher_classification_allocations',
            'voucher_classification_filters',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
