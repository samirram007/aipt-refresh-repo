<?php

namespace App\Modules\TenantModules\v1\Agent\Database\Seeders;

use App\Modules\TenantModules\v1\Agent\Models\Agent;
use Illuminate\Database\Seeder;

class AgentSeeder extends Seeder
{
    public function run(): void
    {
        Agent::create(['name' => 'Sample Agent']);

        // Uncomment to use factory if available
        // Agent::factory()->count(10)->create();
    }
}
