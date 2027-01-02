<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        Schema::create('account_ledgers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name')->unique();
            $table->string('code')->unique();
            $table->uuid('account_group_id')->nullable();

            $table->string('description')->nullable();
            $table->string('status')->default('active');
            $table->string('icon')->nullable();
            $table->boolean('is_system')->default(false);
            $table->boolean('is_hidden')->default(false);
            $table->uuid('ledgerable_id')->nullable();
            $table->string('ledgerable_type')->nullable();

            $table->timestamps();
            $table->index(['ledgerable_id', 'ledgerable_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('account_ledgers', function (Blueprint $table) {
            $table->dropForeign(['account_group_id']);
        });
        Schema::dropIfExists('account_ledgers');
    }
};
