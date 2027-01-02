<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        Schema::create('document_users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->uuid('document_id')->index();
            $table->uuid('user_id')->index();
            $table->string('access_level', 20)->default('view');
            $table->uuid('created_by')->nullable();
            $table->timestamps();

            $table->unique(['document_id', 'user_id']);
            $table->foreign('document_id')->references('id')->on('documents')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_users');
    }
};
