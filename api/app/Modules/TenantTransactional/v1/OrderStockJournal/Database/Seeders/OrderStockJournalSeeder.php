<?php

namespace App\Modules\TenantTransactional\v1\OrderStockJournal\Database\Seeders;

use App\Modules\TenantTransactional\v1\OrderStockJournal\Models\OrderStockJournal;
use Illuminate\Database\Seeder;

class OrderStockJournalSeeder extends Seeder
{
    public function run(): void
    {
        OrderStockJournal::create(['name' => 'Sample OrderStockJournal']);

        // Uncomment to use factory if available
        // OrderStockJournal::factory()->count(10)->create();
    }
}
