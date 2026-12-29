<?php

use App\Enums\QuantityType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Module group: Central reference data (currencies, countries, states,
 * languages, GST registration types, HSN/SAC codes).
 * Connection: central.
 *
 * The module migrations for these tables use the default connection, so the
 * central copies are created here.
 */
return new class extends Migration
{
    protected $connection = 'central';

    public function up(): void
    {
        $schema = Schema::connection('central');

        if (! $schema->hasTable('currencies')) {
            $schema->create('currencies', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('name');
                $table->string('code')->unique();
                $table->string('symbol')->nullable();
                $table->string('country')->nullable();
                $table->string('exchange_rate')->nullable();
                $table->string('decimal_places')->default('2');
                $table->string('status')->default('active');
                $table->string('format')->default('1,234.56');
                $table->string('thousands_separator')->default(',');
                $table->string('decimal_separator')->default('.');
                $table->enum('symbol_position', ['before', 'after'])->default('before');
                $table->timestamps();
            });
        }

        if (! $schema->hasTable('countries')) {
            $schema->create('countries', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('name');
                $table->string('phone_code')->nullable();
                $table->string('iso_code')->nullable();
                $table->timestamps();
            });
        }

        if (! $schema->hasTable('states')) {
            $schema->create('states', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('name');
                $table->string('code')->unique();
                $table->uuid('country_id')->nullable();
                $table->string('gst_code')->nullable();
                $table->timestamps();
            });
        }

        if (! $schema->hasTable('languages')) {
            $schema->create('languages', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('name');
                $table->string('code')->unique();
                $table->string('locale')->unique();
                $table->string('direction')->default('ltr');
                $table->string('flag')->nullable();
                $table->boolean('is_default')->default(false);
                $table->timestamps();
            });
        }

        if (! $schema->hasTable('gst_registration_types')) {
            $schema->create('gst_registration_types', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('name')->unique();
                $table->string('status')->default('active');
                $table->timestamps();
            });
        }

        if (! $schema->hasTable('hsn_sac_codes')) {
            $schema->create('hsn_sac_codes', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('code')->unique();
                $table->string('description')->nullable();
                $table->string('status')->default('active');
                $table->enum('type', ['hsn', 'sac'])->default('hsn');
                $table->uuid('gst_slab_id')->nullable();
                $table->uuid('gst_category_id')->nullable();
                $table->enum('gst_type', ['cgst_sgst', 'igst'])->nullable();
                $table->boolean('is_gst_inclusive')->default(false);
                $table->timestamps();
            });
        }
        if (! $schema->hasTable('unique_quantity_codes')) {
            $schema->create('unique_quantity_codes', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('name')->unique();
                $table->string('code')->unique();
                $table->enum('quantity_type', array_column(QuantityType::cases(), 'value'))
                    ->default(QuantityType::Measure->value);

                $table->string('description')->nullable();
                $table->string('status')->default('active');
                $table->string('icon')->nullable();

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        $schema = Schema::connection('central');

        foreach (['unique_quantity_codes', 'hsn_sac_codes', 'gst_registration_types', 'languages', 'states', 'countries', 'currencies'] as $table) {
            $schema->dropIfExists($table);
        }
    }
};
