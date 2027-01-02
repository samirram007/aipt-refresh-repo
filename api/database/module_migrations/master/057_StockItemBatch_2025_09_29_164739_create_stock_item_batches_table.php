<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        Schema::create('stock_item_batches', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('stock_item_id');
            $table->string('batch_no');
            $table->decimal('quantity', 15, 3);
            $table->uuid('storage_unit_id');
            $table->date('manufacture_date');
            $table->date('expiry_date')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->foreign('stock_item_id')->references('id')->on('stock_items')->onDelete('cascade');
            // $table->foreign('storage_unit_id')->references('id')->on('storage_units')->onDelete('restrict');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_item_batches');
    }
};
