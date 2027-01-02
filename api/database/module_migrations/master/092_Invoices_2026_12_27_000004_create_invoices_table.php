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

        if (! $schema->hasTable('invoices')) {
            $schema->create('invoices', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('tenant_id')->nullable()->index();
                $table->uuid('company_id')->nullable();
                $table->uuid('customer_id');
                $table->uuid('sales_order_id')->nullable();
                $table->string('invoice_number')->nullable();
                $table->string('status')->default('draft');
                $table->decimal('subtotal', 15, 2)->default(0);
                $table->decimal('tax_amount', 15, 2)->default(0);
                $table->decimal('total', 15, 2)->default(0);
                $table->decimal('amount_paid', 15, 2)->default(0);
                $table->date('issue_date')->nullable();
                $table->date('due_date')->nullable();
                $table->uuid('fiscal_year_id')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::connection('company')->dropIfExists('invoices');
    }
};
