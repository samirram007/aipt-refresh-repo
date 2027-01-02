<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        if (! Schema::hasTable('voucher_types')) {
            return;
        }

        Schema::table('voucher_types', function (Blueprint $table) {
            if (! Schema::hasColumn('voucher_types', 'company_id')) {
                $table->uuid('company_id')->nullable()->index();
            }

            if (! Schema::hasColumn('voucher_types', 'classification_group_id')) {
                $table->uuid('classification_group_id')->nullable()->index();
            }

            if (! Schema::hasColumn('voucher_types', 'base_voucher_type_id')) {
                $table->uuid('base_voucher_type_id')->nullable();
            }

            if (! Schema::hasColumn('voucher_types', 'origin')) {
                $table->string('origin')->default('system');
            }

            if (! Schema::hasColumn('voucher_types', 'capabilities')) {
                $table->json('capabilities')->nullable();
            }

            if (! Schema::hasColumn('voucher_types', 'default_class_id')) {
                $table->uuid('default_class_id')->nullable();
            }

            if (! Schema::hasColumn('voucher_types', 'settings')) {
                $table->json('settings')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('voucher_types')) {
            return;
        }

        Schema::table('voucher_types', function (Blueprint $table) {
            foreach (['settings', 'default_class_id', 'capabilities', 'origin', 'base_voucher_type_id', 'classification_group_id', 'company_id'] as $column) {
                if (Schema::hasColumn('voucher_types', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
