<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        Schema::table('voucher_references', function (Blueprint $table) {
            if (! Schema::hasColumn('voucher_references', 'referenced_voucher_id')) {
                $table->uuid('referenced_voucher_id')->nullable();
            }
            if (! Schema::hasColumn('voucher_references', 'reference_type')) {
                $table->string('reference_type')->nullable();
            }
            if (! Schema::hasColumn('voucher_references', 'reference_name')) {
                $table->string('reference_name')->nullable();
            }
            if (! Schema::hasColumn('voucher_references', 'amount')) {
                $table->decimal('amount', 15, 2)->nullable();
            }
        });
    }

    public function down(): void {}
};
