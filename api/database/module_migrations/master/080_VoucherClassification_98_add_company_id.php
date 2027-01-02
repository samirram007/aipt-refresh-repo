<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        Schema::table('voucher_classifications', function (Blueprint $table) {
            if (! Schema::hasColumn('voucher_classifications', 'company_id')) {
                $table->uuid('company_id')->nullable();
            }
            if (! Schema::hasColumn('voucher_classifications', 'voucher_type_id')) {
                // exists
            }
            if (! Schema::hasColumn('voucher_classifications', 'is_default')) {
                $table->boolean('is_default')->default(false);
            }
            if (! Schema::hasColumn('voucher_classifications', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    public function down(): void {}
};
