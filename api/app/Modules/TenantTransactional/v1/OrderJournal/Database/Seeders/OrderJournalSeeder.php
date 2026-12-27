<?php

namespace App\Modules\TenantTransactional\v1\OrderJournal\Database\Seeders;

use App\Modules\TenantTransactional\v1\OrderJournal\Models\OrderJournal;
use Illuminate\Database\Seeder;

class OrderJournalSeeder extends Seeder
{
    public function run(): void
    {
        OrderJournal::create(['name' => 'Sample OrderJournal']);

        // Uncomment to use factory if available
        // OrderJournal::factory()->count(10)->create();
    }
}
