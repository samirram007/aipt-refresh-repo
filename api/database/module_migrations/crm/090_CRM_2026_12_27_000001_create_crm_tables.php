<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'tenant';

    public function up(): void
    {
        $schema = Schema::connection('tenant');

        $schema->create('crm_organizations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->uuid('company_id')->nullable();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->string('industry')->nullable();
            $table->uuid('erp_customer_id')->nullable()->index();
            $table->timestamps();
        });

        $schema->create('crm_contacts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->uuid('company_id')->nullable();
            $table->uuid('crm_company_id')->nullable();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('company')->nullable();
            $table->string('designation')->nullable();
            $table->string('type')->default('customer');
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('zip_code')->nullable();
            $table->string('country')->nullable();
            $table->text('notes')->nullable();
            $table->json('preferences')->nullable();
            $table->uuid('erp_customer_id')->nullable();
            $table->uuid('erp_contact_id')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'email']);
        });

        $schema->create('crm_leads', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->uuid('company_id')->nullable();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('company');
            $table->string('source')->nullable();
            $table->string('status')->default('new');
            $table->integer('score')->default(0);
            $table->decimal('value', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->uuid('assigned_to')->nullable();
            $table->uuid('crm_company_id')->nullable();
            $table->uuid('contact_id')->nullable();
            $table->uuid('erp_customer_id')->nullable();
            $table->string('conversion_status')->nullable();
            $table->timestamp('converted_at')->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'email']);
        });

        $schema->create('crm_lead_conversions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->uuid('lead_id')->index();
            $table->uuid('company_id')->nullable();
            $table->string('status')->default('pending');
            $table->string('idempotency_key')->nullable()->unique();
            $table->uuid('erp_customer_id')->nullable();
            $table->text('error')->nullable();
            $table->integer('attempts')->default(0);
            $table->timestamps();
        });

        $schema->create('crm_pipeline_stages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->string('name');
            $table->string('stage_key');
            $table->integer('probability')->default(0);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        $schema->create('crm_opportunities', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->uuid('company_id')->nullable();
            $table->string('name');
            $table->uuid('lead_id')->nullable();
            $table->uuid('contact_id')->nullable();
            $table->uuid('crm_company_id')->nullable();
            $table->uuid('erp_customer_id')->nullable();
            $table->decimal('value', 15, 2)->default(0);
            $table->date('expected_close_date')->nullable();
            $table->uuid('sales_rep_id')->nullable();
            $table->uuid('pipeline_stage_id')->nullable();
            $table->string('stage')->default('qualification');
            $table->integer('probability')->default(0);
            $table->json('products')->nullable();
            $table->json('competitors')->nullable();
            $table->text('loss_reason')->nullable();
            $table->string('status')->default('open');
            $table->uuid('erp_sales_order_id')->nullable();
            $table->string('erp_sales_order_status')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'status']);
        });

        $schema->create('crm_activities', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->uuid('company_id')->nullable();
            $table->string('type');
            $table->string('subject');
            $table->text('description')->nullable();
            $table->timestamp('due_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('reminder_at')->nullable();
            $table->uuid('assigned_to')->nullable();
            $table->uuid('lead_id')->nullable()->index();
            $table->uuid('contact_id')->nullable()->index();
            $table->uuid('opportunity_id')->nullable()->index();
            $table->uuid('erp_customer_id')->nullable()->index();
            $table->timestamps();
        });

        $schema->create('crm_quotations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->uuid('company_id')->nullable();
            $table->string('quotation_number')->unique();
            $table->uuid('opportunity_id')->nullable()->index();
            $table->uuid('contact_id')->nullable();
            $table->uuid('lead_id')->nullable();
            $table->uuid('erp_customer_id')->nullable();
            $table->string('origin')->default('crm');
            $table->string('status')->default('draft');
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->string('currency', 3)->default('USD');
            $table->date('valid_until')->nullable();
            $table->text('terms_conditions')->nullable();
            $table->string('approval_status')->default('pending');
            $table->integer('revision')->default(1);
            $table->timestamp('accepted_at')->nullable();
            $table->uuid('erp_sales_order_id')->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();
        });

        $schema->create('crm_quotation_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('quotation_id')->index();
            $table->uuid('product_id')->nullable();
            $table->string('description');
            $table->decimal('quantity', 15, 3)->default(1);
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->decimal('discount_percent', 8, 2)->default(0);
            $table->decimal('tax_rate', 8, 2)->default(0);
            $table->decimal('line_total', 15, 2)->default(0);
            $table->timestamps();
        });

        $schema->create('crm_customer_links', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->uuid('company_id')->nullable();
            $table->uuid('erp_customer_id')->index();
            $table->uuid('lead_id')->nullable();
            $table->uuid('contact_id')->nullable();
            $table->uuid('crm_company_id')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'company_id', 'erp_customer_id']);
        });

        $schema->create('crm_timeline_entries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->uuid('company_id')->nullable();
            $table->uuid('erp_customer_id')->nullable()->index();
            $table->uuid('lead_id')->nullable();
            $table->uuid('contact_id')->nullable();
            $table->string('type');
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamp('occurred_at');
            $table->string('source')->default('crm');
            $table->string('reference_type')->nullable();
            $table->string('reference_id')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $schema = Schema::connection('tenant');
        foreach ([
            'crm_timeline_entries', 'crm_customer_links', 'crm_quotation_items', 'crm_quotations',
            'crm_activities', 'crm_opportunities', 'crm_pipeline_stages', 'crm_lead_conversions',
            'crm_leads', 'crm_contacts', 'crm_organizations',
        ] as $table) {
            $schema->dropIfExists($table);
        }
    }
};
