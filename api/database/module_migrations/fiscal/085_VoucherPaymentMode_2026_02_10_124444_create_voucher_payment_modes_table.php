<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        Schema::create('voucher_payment_modes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('voucher_id');
            $table->string('payment_mode', 20);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voucher_payment_modes');
    }
};
