<?php

namespace App\Modules\TenantTransactional\v1\StockJournalEntry\Database\Seeders;

use App\Modules\TenantTransactional\v1\StockJournalEntry\Models\StockJournalEntry;
use Illuminate\Database\Seeder;

class StockJournalEntrySeeder extends Seeder
{
    public function run(): void
    {
        // StockJournalEntry::create(['name' => 'Sample StockJournalEntry']);

        // Uncomment to use factory if available
        // StockJournalEntry::factory()->count(10)->create();
    }
}
