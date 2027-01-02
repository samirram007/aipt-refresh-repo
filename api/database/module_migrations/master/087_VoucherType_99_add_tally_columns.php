<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        Schema::table('voucher_types', function (Blueprint $table) {
            if (! Schema::hasColumn('voucher_types', 'company_id')) {
                $table->uuid('company_id')->nullable();
            }
            if (! Schema::hasColumn('voucher_types', 'category_id')) {
                $table->uuid('category_id')->nullable();
            }
            if (! Schema::hasColumn('voucher_types', 'parent_type_id')) {
                $table->uuid('parent_type_id')->nullable();
            }
            if (! Schema::hasColumn('voucher_types', 'alias')) {
                $table->string('alias')->nullable();
            }
            if (! Schema::hasColumn('voucher_types', 'numbering_mode')) {
                $table->string('numbering_mode')->default('OWN_SERIES');
            }
            if (! Schema::hasColumn('voucher_types', 'numbering_method')) {
                $table->string('numbering_method')->default('AUTOMATIC');
            }
            if (! Schema::hasColumn('voucher_types', 'print_after_save')) {
                $table->boolean('print_after_save')->default(false);
            }
            if (! Schema::hasColumn('voucher_types', 'is_system_default')) {
                $table->boolean('is_system_default')->default(false);
            }
            if (! Schema::hasColumn('voucher_types', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    public function down(): void
    {
        // no-op
    }
};
