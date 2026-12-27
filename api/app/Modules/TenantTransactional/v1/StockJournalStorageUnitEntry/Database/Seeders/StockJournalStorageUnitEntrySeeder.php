<?php

namespace App\Modules\TenantTransactional\v1\StockJournalStorageUnitEntry\Database\Seeders;

use App\Modules\TenantTransactional\v1\StockJournalStorageUnitEntry\Models\StockJournalStorageUnitEntry;
use Illuminate\Database\Seeder;

class StockJournalStorageUnitEntrySeeder extends Seeder
{
    public function run(): void
    {
        StockJournalStorageUnitEntry::create(['name' => 'Sample StockJournalStorageUnitEntry']);

        // Uncomment to use factory if available
        // StockJournalStorageUnitEntry::factory()->count(10)->create();
    }
}
