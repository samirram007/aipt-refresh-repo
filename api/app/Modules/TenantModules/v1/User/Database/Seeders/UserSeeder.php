<?php

namespace App\Modules\TenantModules\v1\User\Database\Seeders;

use App\Modules\TenantModules\v1\User\Models\UserAccount;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // UserAccount::create(['name' => 'Sample User']);

        // Uncomment to use factory if available
        // UserAccount::factory()->count(10)->create();
    }
}
