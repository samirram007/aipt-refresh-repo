<?php

namespace App\Modules\TransactionModules\v1\VoucherReference\Database\Seeders;

use App\Modules\TransactionModules\v1\VoucherReference\Models\VoucherReference;
use Illuminate\Database\Seeder;

class VoucherReferenceSeeder extends Seeder
{
    public function run(): void
    {
        VoucherReference::create(['name' => 'Sample VoucherReference']);

        // Uncomment to use factory if available
        // VoucherReference::factory()->count(10)->create();
    }
}
