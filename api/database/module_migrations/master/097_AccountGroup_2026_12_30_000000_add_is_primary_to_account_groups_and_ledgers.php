<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        if (Schema::hasTable('account_groups') && ! Schema::hasColumn('account_groups', 'is_primary')) {
            Schema::table('account_groups', function (Blueprint $table) {
                $table->boolean('is_primary')->default(false);
            });
        }

        if (Schema::hasTable('account_ledgers') && ! Schema::hasColumn('account_ledgers', 'is_primary')) {
            Schema::table('account_ledgers', function (Blueprint $table) {
                $table->boolean('is_primary')->default(false);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('account_groups') && Schema::hasColumn('account_groups', 'is_primary')) {
            Schema::table('account_groups', function (Blueprint $table) {
                $table->dropColumn('is_primary');
            });
        }

        if (Schema::hasTable('account_ledgers') && Schema::hasColumn('account_ledgers', 'is_primary')) {
            Schema::table('account_ledgers', function (Blueprint $table) {
                $table->dropColumn('is_primary');
            });
        }
    }
};
