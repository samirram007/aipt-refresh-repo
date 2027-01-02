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

        if ($schema->hasTable('companies') && ! $schema->hasColumn('companies', 'fiscal_year')) {
            $schema->table('companies', function (Blueprint $table) {
                $table->integer('fiscal_year')->nullable();
            });
        }
    }

    public function down(): void
    {
        $schema = Schema::connection('central');

        if ($schema->hasTable('companies') && $schema->hasColumn('companies', 'fiscal_year')) {
            $schema->table('companies', function (Blueprint $table) {
                $table->dropColumn('fiscal_year');
            });
        }
    }
};
