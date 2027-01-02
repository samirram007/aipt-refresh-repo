<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        if (! Schema::hasTable('territories')) {
            Schema::create('territories', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->uuid('parent_id')->nullable();
                $table->string('name');
                $table->string('level_type')->nullable();
                $table->timestamps();
                $table->blamable();
            });
        }

        if (! Schema::hasTable('salespersons')) {
            Schema::create('salespersons', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->uuid('user_id')->nullable();
                $table->string('name');
                $table->string('phone')->nullable();
                $table->uuid('territory_id')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->blamable();
            });
        }

        if (! Schema::hasTable('item_batches')) {
            Schema::create('item_batches', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->uuid('stock_item_id');
                $table->string('batch_no');
                $table->date('mfg_date')->nullable();
                $table->date('expiry_date')->nullable();
                $table->decimal('mrp', 15, 2)->default(0);
                $table->decimal('purchase_rate', 15, 2)->default(0);
                $table->decimal('sale_rate', 15, 2)->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->blamable();
                $table->unique(['company_id', 'stock_item_id', 'batch_no']);
            });
        }

        if (! Schema::hasTable('price_lists')) {
            Schema::create('price_lists', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->string('name');
                $table->date('effective_from');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->blamable();
                $table->unique(['company_id', 'name', 'effective_from']);
            });
        }

        if (! Schema::hasTable('price_list_items')) {
            Schema::create('price_list_items', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('price_list_id');
                $table->uuid('stock_item_id');
                $table->decimal('min_qty', 15, 4)->default(0);
                $table->decimal('max_qty', 15, 4)->nullable();
                $table->decimal('rate', 15, 2)->default(0);
                $table->decimal('discount_percent', 5, 2)->default(0);
                $table->timestamps();
                $table->blamable();
                $table->unique(['price_list_id', 'stock_item_id', 'min_qty']);
            });
        }

        if (! Schema::hasTable('trade_schemes')) {
            Schema::create('trade_schemes', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->string('name');
                $table->string('scheme_type');
                $table->date('valid_from');
                $table->date('valid_to');
                $table->uuid('price_list_id')->nullable();
                $table->uuid('territory_id')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->blamable();
            });
        }

        if (! Schema::hasTable('trade_scheme_rules')) {
            Schema::create('trade_scheme_rules', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('scheme_id');
                $table->uuid('trigger_item_id');
                $table->decimal('min_qty', 15, 4)->default(0);
                $table->uuid('free_item_id')->nullable();
                $table->decimal('free_qty', 15, 4)->default(0);
                $table->decimal('discount_percent', 5, 2)->default(0);
                $table->decimal('discount_amount', 15, 2)->default(0);
                $table->timestamps();
                $table->blamable();
            });
        }

        if (! Schema::hasTable('party_distribution_profiles')) {
            Schema::create('party_distribution_profiles', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('account_ledger_id');
                $table->uuid('price_list_id')->nullable();
                $table->uuid('territory_id')->nullable();
                $table->uuid('salesperson_id')->nullable();
                $table->string('beat_day')->nullable();
                $table->decimal('credit_limit', 15, 2)->default(0);
                $table->integer('credit_days')->default(0);
                $table->boolean('block_on_credit_exceed')->default(true);
                $table->timestamps();
                $table->blamable();
                $table->unique('account_ledger_id');
            });
        }

        if (! Schema::hasTable('voucher_item_fulfillments')) {
            Schema::create('voucher_item_fulfillments', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('source_voucher_id');
                $table->uuid('target_voucher_id');
                $table->uuid('stock_item_id');
                $table->decimal('fulfilled_qty', 15, 4)->default(0);
                $table->timestamps();
                $table->blamable();
            });
        }
    }

    public function down(): void
    {
        foreach (['voucher_item_fulfillments', 'party_distribution_profiles', 'trade_scheme_rules', 'trade_schemes', 'price_list_items', 'price_lists', 'item_batches', 'salespersons', 'territories'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
