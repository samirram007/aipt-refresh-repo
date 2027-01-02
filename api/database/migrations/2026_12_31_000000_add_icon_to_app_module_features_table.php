<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'central';

    public function up(): void
    {
        $schema = Schema::connection('central');

        if (! $schema->hasTable('app_module_features')) {
            return;
        }

        if (! $schema->hasColumn('app_module_features', 'icon')) {
            $schema->table('app_module_features', function (Blueprint $table) {
                $table->string('icon')->nullable();
            });
        }
    }

    public function down(): void
    {
        $schema = Schema::connection('central');

        if ($schema->hasTable('app_module_features') && $schema->hasColumn('app_module_features', 'icon')) {
            $schema->table('app_module_features', function (Blueprint $table) {
                $table->dropColumn('icon');
            });
        }
    }
};
