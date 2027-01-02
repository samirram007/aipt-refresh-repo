<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        if (Schema::hasTable('gst_tax_slabs') && ! Schema::hasColumn('gst_tax_slabs', 'stock_group_id')) {
            Schema::table('gst_tax_slabs', function (Blueprint $table) {
                $table->uuid('stock_group_id')->nullable()->after('stock_item_id');
                $table->index(['company_id', 'stock_group_id']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('gst_tax_slabs') && Schema::hasColumn('gst_tax_slabs', 'stock_group_id')) {
            Schema::table('gst_tax_slabs', function (Blueprint $table) {
                $table->dropIndex(['company_id', 'stock_group_id']);
                $table->dropColumn('stock_group_id');
            });
        }
    }
};
