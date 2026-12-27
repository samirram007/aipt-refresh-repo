<?php

namespace App\Modules\TenantTransactional\v1\VoucherPaymentMode\Database\Seeders;

use App\Modules\TenantTransactional\v1\VoucherPaymentMode\Models\VoucherPaymentMode;
use Illuminate\Database\Seeder;

class VoucherPaymentModeSeeder extends Seeder
{
    public function run(): void
    {
        VoucherPaymentMode::create(['name' => 'Sample VoucherPaymentMode']);

        // Uncomment to use factory if available
        // VoucherPaymentMode::factory()->count(10)->create();
    }
}
