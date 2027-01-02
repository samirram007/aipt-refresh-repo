<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        Schema::create('stock_journals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('journal_no');
            $table->date('journal_date');
            $table->uuid('voucher_id')->nullable();
            $table->string('type'); // 'in', 'out', 'transfer', 'production'
            $table->text('remarks')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_journals');
    }
};
