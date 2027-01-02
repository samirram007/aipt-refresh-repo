<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        if (! Schema::hasTable('stock_journal_storage_unit_entries')) {
            return;
        }

        Schema::table('stock_journal_storage_unit_entries', function (Blueprint $table) {
            if (! Schema::hasColumn('stock_journal_storage_unit_entries', 'item_batch_id')) {
                $table->uuid('item_batch_id')->nullable();
            }
            if (! Schema::hasColumn('stock_journal_storage_unit_entries', 'billed_quantity')) {
                $table->decimal('billed_quantity', 15, 4)->default(0);
            }
        });
    }

    public function down(): void {}
};
