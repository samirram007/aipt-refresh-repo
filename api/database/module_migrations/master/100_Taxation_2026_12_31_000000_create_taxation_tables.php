<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        if (! Schema::hasTable('indian_states')) {
            Schema::create('indian_states', function (Blueprint $table) {
                $table->string('state_code', 2)->primary();
                $table->string('name');
                $table->boolean('is_union_territory')->default(false);
                $table->timestamps();
                $table->blamable();
            });
        }

        if (! Schema::hasTable('company_tax_registrations')) {
            Schema::create('company_tax_registrations', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->uuid('branch_id')->nullable();
                $table->string('gstin', 15);
                $table->string('state_code', 2)->nullable();
                $table->string('registration_type')->default('REGULAR');
                $table->string('tan_number', 10)->nullable();
                $table->string('pan_number', 10);
                $table->boolean('einvoice_enabled')->default(false);
                $table->boolean('ewaybill_enabled')->default(false);
                $table->decimal('ewaybill_threshold', 15, 2)->default(50000);
                $table->date('effective_from');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->blamable();
                $table->unique(['company_id', 'gstin']);
            });
        }

        if (! Schema::hasTable('tax_hsn_sac_masters')) {
            Schema::create('tax_hsn_sac_masters', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->string('code', 8);
                $table->string('code_type');
                $table->text('description');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->blamable();
                $table->unique(['company_id', 'code']);
            });
        }

        if (! Schema::hasTable('gst_tax_slabs')) {
            Schema::create('gst_tax_slabs', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->uuid('hsn_sac_id')->nullable();
                $table->uuid('stock_item_id')->nullable();
                $table->uuid('account_ledger_id')->nullable();
                $table->string('taxability_type')->default('TAXABLE');
                $table->date('effective_from');
                $table->decimal('min_unit_price', 15, 2)->default(0);
                $table->decimal('max_unit_price', 15, 2)->nullable();
                $table->decimal('igst_rate', 5, 2)->default(0);
                $table->decimal('cgst_rate', 5, 2)->default(0);
                $table->decimal('sgst_rate', 5, 2)->default(0);
                $table->decimal('cess_rate', 5, 2)->default(0);
                $table->decimal('cess_flat_per_unit', 15, 2)->default(0);
                $table->boolean('is_reverse_charge')->default(false);
                $table->timestamps();
                $table->blamable();
            });
        }

        if (! Schema::hasTable('party_tax_profiles')) {
            Schema::create('party_tax_profiles', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('account_ledger_id');
                $table->string('gst_registration_type')->default('UNREGISTERED');
                $table->string('gstin', 15)->nullable();
                $table->string('pan', 10)->nullable();
                $table->string('state_code', 2)->nullable();
                $table->boolean('is_tds_applicable')->default(false);
                $table->uuid('default_tds_section_id')->nullable();
                $table->string('lower_deduction_cert_no')->nullable();
                $table->decimal('lower_deduction_rate', 5, 2)->nullable();
                $table->date('lower_deduction_valid_to')->nullable();
                $table->boolean('is_tcs_applicable')->default(false);
                $table->uuid('default_tcs_section_id')->nullable();
                $table->boolean('is_transporter')->default(false);
                $table->string('transporter_id', 15)->nullable();
                $table->timestamps();
                $table->blamable();
                $table->unique('account_ledger_id');
            });
        }

        if (! Schema::hasTable('tax_ledger_mappings')) {
            Schema::create('tax_ledger_mappings', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->string('tax_component');
                $table->string('direction');
                $table->decimal('rate_percent', 5, 2)->nullable();
                $table->uuid('account_ledger_id');
                $table->timestamps();
                $table->blamable();
                $table->unique(['company_id', 'tax_component', 'direction', 'rate_percent']);
            });
        }

        if (! Schema::hasTable('tds_tcs_sections')) {
            Schema::create('tds_tcs_sections', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('company_id')->nullable();
                $table->string('tax_category');
                $table->string('section_code', 20);
                $table->string('nature_of_payment', 150);
                $table->date('effective_from');
                $table->decimal('single_txn_threshold', 15, 2)->default(0);
                $table->decimal('annual_aggregate_threshold', 15, 2)->default(0);
                $table->decimal('rate_with_pan', 6, 4)->default(0);
                $table->decimal('rate_without_pan', 6, 4)->default(20);
                $table->uuid('payable_ledger_id');
                $table->uuid('receivable_ledger_id')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->blamable();
                $table->unique(['company_id', 'tax_category', 'section_code', 'effective_from']);
            });
        }

        if (! Schema::hasTable('voucher_tax_lines')) {
            Schema::create('voucher_tax_lines', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('voucher_id');
                $table->uuid('stock_item_id')->nullable();
                $table->uuid('account_ledger_id')->nullable();
                $table->string('hsn_sac_code', 8);
                $table->string('taxability_type', 20);
                $table->decimal('taxable_value', 15, 2)->default(0);
                $table->decimal('igst_rate', 5, 2)->default(0);
                $table->decimal('igst_amount', 15, 2)->default(0);
                $table->decimal('cgst_rate', 5, 2)->default(0);
                $table->decimal('cgst_amount', 15, 2)->default(0);
                $table->decimal('sgst_rate', 5, 2)->default(0);
                $table->decimal('sgst_amount', 15, 2)->default(0);
                $table->decimal('cess_rate', 5, 2)->default(0);
                $table->decimal('cess_amount', 15, 2)->default(0);
                $table->boolean('is_reverse_charge')->default(false);
                $table->string('itc_eligibility')->default('ELIGIBLE');
                $table->timestamps();
                $table->blamable();
            });
        }

        if (! Schema::hasTable('voucher_tds_tcs_entries')) {
            Schema::create('voucher_tds_tcs_entries', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('voucher_id');
                $table->uuid('section_id');
                $table->uuid('party_ledger_id');
                $table->string('pan_quoted', 10)->nullable();
                $table->decimal('base_amount', 15, 2)->default(0);
                $table->decimal('applied_rate', 6, 4)->default(0);
                $table->decimal('tax_amount', 15, 2)->default(0);
                $table->string('challan_no', 30)->nullable();
                $table->date('challan_date')->nullable();
                $table->string('bsr_code', 10)->nullable();
                $table->string('status')->default('DEDUCTED');
                $table->timestamps();
                $table->blamable();
            });
        }

        if (! Schema::hasTable('voucher_einvoice_ewaybill')) {
            Schema::create('voucher_einvoice_ewaybill', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('voucher_id');
                $table->string('irn', 64)->nullable();
                $table->string('ack_no', 30)->nullable();
                $table->timestamp('ack_date')->nullable();
                $table->text('signed_qr_code')->nullable();
                $table->string('einvoice_status')->default('NOT_APPLICABLE');
                $table->string('ewb_no', 20)->nullable();
                $table->timestamp('ewb_date')->nullable();
                $table->timestamp('ewb_valid_upto')->nullable();
                $table->integer('distance_km')->default(0);
                $table->string('transport_mode')->default('ROAD');
                $table->string('vehicle_type')->default('REGULAR');
                $table->string('ewb_status')->default('NOT_APPLICABLE');
                $table->timestamps();
                $table->blamable();
                $table->unique('voucher_id');
            });
        }
    }

    public function down(): void
    {
        foreach (['voucher_einvoice_ewaybill', 'voucher_tds_tcs_entries', 'voucher_tax_lines', 'tds_tcs_sections', 'tax_ledger_mappings', 'party_tax_profiles', 'gst_tax_slabs', 'tax_hsn_sac_masters', 'company_tax_registrations', 'indian_states'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
