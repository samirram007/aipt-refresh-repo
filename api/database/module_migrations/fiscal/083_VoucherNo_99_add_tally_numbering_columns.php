<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        Schema::table('voucher_nos', function (Blueprint $table) {
            if (! Schema::hasColumn('voucher_nos', 'effective_from')) {
                $table->date('effective_from')->nullable();
            }
            if (! Schema::hasColumn('voucher_nos', 'format_pattern')) {
                $table->string('format_pattern')->nullable();
            }
            if (! Schema::hasColumn('voucher_nos', 'prefix')) {
                // already exists in many schemas; guard anyway
            }
            if (! Schema::hasColumn('voucher_nos', 'suffix')) {
                $table->string('suffix')->nullable();
            }
            if (! Schema::hasColumn('voucher_nos', 'starting_number')) {
                $table->integer('starting_number')->default(1);
            }
            if (! Schema::hasColumn('voucher_nos', 'zero_padding')) {
                $table->integer('zero_padding')->default(4);
            }
            if (! Schema::hasColumn('voucher_nos', 'reset_period')) {
                $table->string('reset_period')->default('YEARLY');
            }
            if (! Schema::hasColumn('voucher_nos', 'is_branch_wise')) {
                $table->boolean('is_branch_wise')->default(false);
            }
            if (! Schema::hasColumn('voucher_nos', 'prevent_duplicates')) {
                $table->boolean('prevent_duplicates')->default(true);
            }
        });
    }

    public function down(): void
    {
        // no-op
    }
};
