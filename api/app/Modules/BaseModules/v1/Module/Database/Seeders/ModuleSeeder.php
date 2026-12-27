<?php

namespace App\Modules\BaseModules\v1\Module\Database\Seeders;

use App\Modules\BaseModules\v1\Module\Models\Module;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        Module::create(['name' => 'Sample Module']);

        // Uncomment to use factory if available
        // Module::factory()->count(10)->create();
    }
}
