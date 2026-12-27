<?php

namespace App\Modules\TenantModules\v1\TestItem\Database\Seeders;

use App\Modules\TenantModules\v1\TestItem\Models\TestItem;
use Illuminate\Database\Seeder;

class TestItemSeeder extends Seeder
{
    public function run(): void
    {
        TestItem::create(['name' => 'Sample TestItem']);

        // Uncomment to use factory if available
        // TestItem::factory()->count(10)->create();
    }
}
