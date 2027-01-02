<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {
            if (! Schema::hasColumn('vouchers', 'classification_id')) {
                $table->uuid('classification_id')->nullable();
            }
            if (! Schema::hasColumn('vouchers', 'stock_journal_id')) {
                $table->uuid('stock_journal_id')->nullable();
            }
            if (! Schema::hasColumn('vouchers', 'party_ledger_id')) {
                $table->uuid('party_ledger_id')->nullable();
            }
            if (! Schema::hasColumn('vouchers', 'reference_no')) {
                $table->string('reference_no')->nullable();
            }
            if (! Schema::hasColumn('vouchers', 'reference_date')) {
                $table->date('reference_date')->nullable();
            }
            if (! Schema::hasColumn('vouchers', 'total_amount')) {
                $table->decimal('total_amount', 15, 2)->nullable();
            }
            if (! Schema::hasColumn('vouchers', 'is_optional')) {
                $table->boolean('is_optional')->default(false);
            }
            if (! Schema::hasColumn('vouchers', 'is_cancelled')) {
                $table->boolean('is_cancelled')->default(false);
            }
        });
    }

    public function down(): void {}
};
