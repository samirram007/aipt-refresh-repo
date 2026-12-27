<?php

namespace App\Modules\TenantTransactional\v1\Journal\Database\Seeders;

use App\Modules\TenantTransactional\v1\Journal\Models\Journal;
use Illuminate\Database\Seeder;

class JournalSeeder extends Seeder
{
    public function run(): void
    {
        Journal::create(['name' => 'Sample Journal']);

        // Uncomment to use factory if available
        // Journal::factory()->count(10)->create();
    }
}
