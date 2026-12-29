<?php

use App\Enums\ActiveInactive;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'central';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('central')->create('companies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->nullable();
            $table->string('name')->unique();
            $table->string('code')->nullable()->unique();
            $table->string('mailing_name')->nullable();
            // $table->string('address')->nullable();
            $table->string('phone_no')->nullable();
            $table->string('mobile_no')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->uuid('company_type_id')->nullable();
            $table->string('cin_no')->nullable();
            $table->string('tin_no')->nullable();
            $table->string('tan_no')->nullable();
            $table->string('gst_no')->nullable();
            $table->string('pan_no')->nullable();
            $table->string('logo')->nullable();
            $table->uuid('currency_id')->nullable();
            // $table->uuid('country_id')->nullable();
            // $table->uuid('state_id')->nullable();
            // $table->string('city')->nullable();
            // $table->string('zip_code')->nullable();
            $table->string('tenant_database')->nullable();
            $table->string('slug')->unique();
            $table->string('subdomain')->unique()->nullable();
            $table->string('schema_name');
            $table->string('plan')->default('starter');
            $table->integer('fiscal_year')->nullable();

            $table->string('owner_name')->nullable();
            $table->string('owner_email')->nullable();
            $table->json('settings')->nullable();
            $table->json('limits')->nullable();
            $table->timestamp('trial_ends_at')->nullable();

            $table->boolean('is_group_company')->default(false);
            $table->string('status')->default(ActiveInactive::Active->value);
            $table->softDeletes();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('central')->dropIfExists('companies');
    }
};
