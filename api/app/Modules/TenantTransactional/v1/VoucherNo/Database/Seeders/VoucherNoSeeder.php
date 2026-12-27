<?php

namespace App\Modules\TenantTransactional\v1\VoucherNo\Database\Seeders;

use App\Modules\TenantTransactional\v1\VoucherNo\Models\VoucherNo;
use Illuminate\Database\Seeder;

class VoucherNoSeeder extends Seeder
{
    public function run(): void
    {
        VoucherNo::create(['name' => 'Sample VoucherNo']);

        // Uncomment to use factory if available
        // VoucherNo::factory()->count(10)->create();
    }
}
