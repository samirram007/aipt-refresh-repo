<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        Schema::table('voucher_dispatch_details', function (Blueprint $table) {
            $cols = ['dispatch_doc_no', 'dispatched_through', 'destination', 'carrier_name', 'lr_rr_no', 'motor_vehicle_no'];
            foreach ($cols as $col) {
                if (! Schema::hasColumn('voucher_dispatch_details', $col)) {
                    $table->string($col)->nullable();
                }
            }
            if (! Schema::hasColumn('voucher_dispatch_details', 'lr_rr_date')) {
                $table->date('lr_rr_date')->nullable();
            }
        });
    }

    public function down(): void {}
};
