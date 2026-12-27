<?php

use App\Enums\ActiveInactive;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Module group: Company type reference.
 * Connection: central.
 */
return new class extends Migration
{
    protected $connection = 'central';

    public function up(): void
    {
        $schema = Schema::connection('central');

        if ($schema->hasTable('company_types')) {
            return;
        }

        $schema->create('company_types', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name')->unique();
            $table->string('code')->unique()->nullable();
            $table->string('description')->nullable();
            $table->enum('status', array_column(ActiveInactive::cases(), 'value'))
                ->default(ActiveInactive::Active->value);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('central')->dropIfExists('company_types');
    }
};
