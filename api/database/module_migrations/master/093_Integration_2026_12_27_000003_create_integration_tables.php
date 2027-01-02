<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        $schema = Schema::connection('company');

        $schema->create('integration_outbox', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('event_id')->unique();
            $table->string('event_type');
            $table->string('event_version')->default('1.0');
            $table->uuid('tenant_id')->index();
            $table->uuid('company_id')->nullable();
            $table->string('aggregate_type');
            $table->string('aggregate_id');
            $table->timestamp('occurred_at');
            $table->string('correlation_id')->nullable();
            $table->string('causation_id')->nullable();
            $table->json('payload');
            $table->string('status')->default('pending')->index();
            $table->integer('attempts')->default(0);
            $table->timestamp('available_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamps();
        });

        $schema->create('integration_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('event_id')->unique();
            $table->string('event_type');
            $table->string('event_version')->default('1.0');
            $table->uuid('tenant_id')->index();
            $table->uuid('company_id')->nullable();
            $table->string('aggregate_type');
            $table->string('aggregate_id');
            $table->timestamp('occurred_at');
            $table->string('correlation_id')->nullable();
            $table->string('causation_id')->nullable();
            $table->json('payload');
            $table->string('source')->default('erp');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        $schema->create('integration_inbox', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('event_id');
            $table->string('consumer');
            $table->uuid('tenant_id')->index();
            $table->uuid('company_id')->nullable();
            $table->string('event_type');
            $table->string('status')->default('processed');
            $table->integer('attempts')->default(0);
            $table->text('last_error')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->unique(['event_id', 'consumer']);
        });

        $schema->create('integration_deliveries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('outbox_id')->index();
            $table->string('consumer');
            $table->string('status')->default('pending');
            $table->integer('attempts')->default(0);
            $table->text('error')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });

        $schema->create('integration_mappings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->uuid('company_id')->nullable();
            $table->string('entity_type');
            $table->string('local_id');
            $table->string('external_system')->default('external');
            $table->string('external_id');
            $table->timestamps();

            $table->unique(['tenant_id', 'entity_type', 'local_id', 'external_system'], 'integration_mappings_unique');
        });

        $schema->create('integration_failures', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('outbox_id')->nullable()->index();
            $table->uuid('event_id')->nullable();
            $table->string('consumer')->nullable();
            $table->text('error');
            $table->json('payload')->nullable();
            $table->timestamp('failed_at');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $schema = Schema::connection('company');
        foreach ([
            'integration_failures', 'integration_mappings', 'integration_deliveries',
            'integration_inbox', 'integration_events', 'integration_outbox',
        ] as $table) {
            $schema->dropIfExists($table);
        }
    }
};
