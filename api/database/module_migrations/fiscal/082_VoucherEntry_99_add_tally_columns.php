<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        Schema::table('voucher_entries', function (Blueprint $table) {
            if (! Schema::hasColumn('voucher_entries', 'entry_type')) {
                $table->string('entry_type')->nullable();
            }
            if (! Schema::hasColumn('voucher_entries', 'amount')) {
                $table->decimal('amount', 15, 2)->nullable();
            }
            if (! Schema::hasColumn('voucher_entries', 'narration')) {
                $table->text('narration')->nullable();
            }
            if (! Schema::hasColumn('voucher_entries', 'sort_order')) {
                $table->integer('sort_order')->default(0);
            }
        });
    }

    public function down(): void {}
};
