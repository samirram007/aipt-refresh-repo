<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        if (Schema::hasTable('voucher_no_sequences')) {
            return;
        }

        Schema::create('voucher_no_sequences', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('voucher_no_config_id');
            $table->string('period_key');
            $table->integer('branch_id')->default(0);
            $table->integer('current_number')->default(0);
            $table->timestamps();

            $table->unique(['voucher_no_config_id', 'period_key', 'branch_id'], 'voucher_no_sequences_unique');
            $table->foreign('voucher_no_config_id', 'vns_config_fk')
                ->references('id')->on('voucher_nos')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voucher_no_sequences');
    }
};
