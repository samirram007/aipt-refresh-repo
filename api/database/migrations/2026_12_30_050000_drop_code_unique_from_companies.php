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

        if (! $schema->hasTable('companies')) {
            return;
        }

        $hasCodeUnique = collect($schema->getIndexes('companies'))->contains(
            fn (array $index) => ! empty($index['unique']) && array_values($index['columns']) === ['code']
        );

        if ($hasCodeUnique) {
            $schema->table('companies', function (Blueprint $table) {
                $table->dropUnique(['code']);
            });
        }
    }

    public function down(): void
    {
        $schema = Schema::connection('central');

        if ($schema->hasTable('companies')) {
            $schema->table('companies', function (Blueprint $table) {
                $table->unique('code');
            });
        }
    }
};
