<?php

namespace App\Modules\TenantTransactional\v1\ReceiptVoucher\Database\Seeders;

use App\Modules\TenantTransactional\v1\ReceiptVoucher\Models\ReceiptVoucher;
use Illuminate\Database\Seeder;

class ReceiptVoucherSeeder extends Seeder
{
    public function run(): void
    {
        ReceiptVoucher::create(['name' => 'Sample ReceiptVoucher']);

        // Uncomment to use factory if available
        // ReceiptVoucher::factory()->count(10)->create();
    }
}
