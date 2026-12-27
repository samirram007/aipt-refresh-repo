<?php

namespace App\Modules\TenantTransactional\v1\VoucherParty\Database\Seeders;

use App\Modules\TenantTransactional\v1\VoucherParty\Models\VoucherParty;
use Illuminate\Database\Seeder;

class VoucherPartySeeder extends Seeder
{
    public function run(): void
    {
        VoucherParty::create(['name' => 'Sample VoucherParty']);

        // Uncomment to use factory if available
        // VoucherParty::factory()->count(10)->create();
    }
}
