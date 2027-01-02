<?php

use App\Enums\CostingMethod;
use App\Enums\MarketValuationMethod;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        Schema::create('test_items', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('name');
            $table->string('code')->unique()->nullable();
            $table->string('print_name')->nullable();
            $table->string('sku')->nullable();
            $table->string('article_no')->nullable();
            $table->string('part_no')->nullable();
            $table->text('description')->nullable();

            $table->uuid('storage_unit_id')->nullable();
            $table->uuid('alternate_storage_unit_id')->nullable();
            $table->decimal('base_unit_value', 15, 6)->nullable();
            $table->decimal('alternate_unit_value', 15, 6)->nullable();

            $table->uuid('unique_quantity_code_id')->nullable();

            $table->enum('type_of_supply', ['capital_goods', 'goods', 'services'])->default('goods');
            $table->boolean('is_negative_sales_allow')->default(false);
            $table->boolean('is_maintain_batch')->default(false);
            $table->boolean('is_maintain_serial')->default(false);
            $table->boolean('use_expiry_date')->default(false);
            $table->boolean('track_manufacturing_date')->default(false);

            $table->boolean('is_finish_goods')->default(true);
            $table->boolean('is_raw_material')->default(false);
            $table->boolean('is_unfinished_goods')->default(false);

            $table->enum('costing_method', CostingMethod::getValues())->nullable();
            $table->enum('market_valuation_method', MarketValuationMethod::getValues())->nullable();
            $table->decimal('reorder_level', 15, 6)->default(0);
            $table->decimal('minimum_stock', 15, 6)->default(0);
            $table->decimal('maximum_stock', 15, 6)->default(0);

            $table->boolean('is_sales_as_new_manufacture')->default(false);
            $table->boolean('is_purchase_as_consumed')->default(false);
            $table->boolean('is_rejection_as_scrap')->default(false);
            $table->boolean('has_bom')->default(false);

            $table->boolean('is_gst_applicable')->nullable();
            $table->decimal('rate_of_duty', 15, 6)->default(0);
            $table->string('hsn_sac_code')->nullable();
            $table->boolean('is_gst_inclusive')->default(false);
            $table->enum('gst_type', ['cgst_sgst', 'igst'])->nullable();

            $table->uuid('stock_item_brand_id')->nullable();
            $table->uuid('stock_category_id')->nullable();
            $table->uuid('stock_group_id')->nullable();

            $table->decimal('mrp', 15, 2)->nullable();
            $table->decimal('standard_cost', 15, 2)->nullable();
            $table->decimal('standard_selling_price', 15, 2)->nullable();

            $table->string('icon')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_items');
    }
};
