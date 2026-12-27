<?php

namespace App\Modules\TenantTransactional\v1\VoucherDispatchDetail\Database\Seeders;

use App\Modules\TenantTransactional\v1\VoucherDispatchDetail\Models\VoucherDispatchDetail;
use Illuminate\Database\Seeder;

class VoucherDispatchDetailSeeder extends Seeder
{
    public function run(): void
    {
        VoucherDispatchDetail::create(['name' => 'Sample VoucherDispatchDetail']);

        // Uncomment to use factory if available
        // VoucherDispatchDetail::factory()->count(10)->create();
    }
}
