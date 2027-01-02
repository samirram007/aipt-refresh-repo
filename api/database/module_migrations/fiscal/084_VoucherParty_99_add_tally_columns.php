<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'company';

    public function up(): void
    {
        Schema::table('voucher_parties', function (Blueprint $table) {
            foreach ([
                'party_name' => 'string',
                'gstin' => 'string',
                'state_code' => 'string',
                'billing_address' => 'text',
                'shipping_address' => 'text',
                'place_of_supply' => 'string',
            ] as $col => $type) {
                if (! Schema::hasColumn('voucher_parties', $col)) {
                    if ($type === 'text') {
                        $table->text($col)->nullable();
                    } else {
                        $table->string($col)->nullable();
                    }
                }
            }
        });
    }

    public function down(): void {}
};
