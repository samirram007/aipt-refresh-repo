<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        Schema::create('voucher_parties', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('voucher_id');
            $table->string('name');
            $table->string('mailing_name');
            $table->string('line1')->nullable();
            $table->string('line2')->nullable();
            $table->string('line3')->nullable();
            $table->uuid('state_id')->nullable();
            $table->uuid('country_id')->nullable();
            $table->uuid('gst_registration_type_id')->nullable();

            $table->string('gstin')->nullable();
            $table->uuid('place_of_supply_state_id')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voucher_parties');
    }
};
