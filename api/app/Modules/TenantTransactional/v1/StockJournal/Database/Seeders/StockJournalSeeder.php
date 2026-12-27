<?php

namespace App\Modules\TenantTransactional\v1\StockJournal\Database\Seeders;

use App\Modules\TenantTransactional\v1\StockJournal\Models\StockJournal;
use Illuminate\Database\Seeder;

class StockJournalSeeder extends Seeder
{
    public function run(): void
    {
        StockJournal::create(['name' => 'Sample StockJournal']);

        // Uncomment to use factory if available
        // StockJournal::factory()->count(10)->create();
    }
}
