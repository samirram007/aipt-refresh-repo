<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        if (! Schema::hasTable('vouchers')) {
            return;
        }

        Schema::table('vouchers', function (Blueprint $table) {
            if (! Schema::hasColumn('vouchers', 'voucher_class_version_id')) {
                $table->uuid('voucher_class_version_id')->nullable();
            }

            if (! Schema::hasColumn('vouchers', 'voucher_configuration_snapshot')) {
                $table->json('voucher_configuration_snapshot')->nullable();
            }

            if (! Schema::hasColumn('vouchers', 'numbering_series_id')) {
                $table->uuid('numbering_series_id')->nullable();
            }

            if (! Schema::hasColumn('vouchers', 'reversal_of_id')) {
                $table->uuid('reversal_of_id')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('vouchers')) {
            return;
        }

        Schema::table('vouchers', function (Blueprint $table) {
            foreach (['reversal_of_id', 'numbering_series_id', 'voucher_configuration_snapshot', 'voucher_class_version_id'] as $column) {
                if (Schema::hasColumn('vouchers', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
