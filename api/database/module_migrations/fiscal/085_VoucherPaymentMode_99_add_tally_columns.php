<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        Schema::table('voucher_payment_modes', function (Blueprint $table) {
            if (! Schema::hasColumn('voucher_payment_modes', 'account_ledger_id')) {
                $table->uuid('account_ledger_id')->nullable();
            }
            if (! Schema::hasColumn('voucher_payment_modes', 'payment_mode')) {
                $table->string('payment_mode')->nullable();
            }
            if (! Schema::hasColumn('voucher_payment_modes', 'instrument_no')) {
                $table->string('instrument_no')->nullable();
            }
            if (! Schema::hasColumn('voucher_payment_modes', 'instrument_date')) {
                $table->date('instrument_date')->nullable();
            }
            if (! Schema::hasColumn('voucher_payment_modes', 'bank_name')) {
                $table->string('bank_name')->nullable();
            }
            if (! Schema::hasColumn('voucher_payment_modes', 'amount')) {
                $table->decimal('amount', 15, 2)->nullable();
            }
        });
    }

    public function down(): void {}
};
