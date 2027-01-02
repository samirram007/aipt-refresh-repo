<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        Schema::table('voucher_categories', function (Blueprint $table) {
            if (! Schema::hasColumn('voucher_categories', 'domain')) {
                $table->string('domain')->default('ACCOUNTING');
            }
            if (! Schema::hasColumn('voucher_categories', 'affects_accounting')) {
                $table->boolean('affects_accounting')->default(true);
            }
            if (! Schema::hasColumn('voucher_categories', 'affects_inventory')) {
                $table->boolean('affects_inventory')->default(false);
            }
            if (! Schema::hasColumn('voucher_categories', 'default_stock_movement')) {
                $table->string('default_stock_movement')->default('NONE');
            }
            if (! Schema::hasColumn('voucher_categories', 'default_form_route')) {
                $table->string('default_form_route')->nullable();
            }
            if (! Schema::hasColumn('voucher_categories', 'is_system_locked')) {
                $table->boolean('is_system_locked')->default(true);
            }
        });
    }

    public function down(): void
    {
        // no-op
    }
};
