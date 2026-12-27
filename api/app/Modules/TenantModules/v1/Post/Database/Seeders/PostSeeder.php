<?php

namespace App\Modules\TenantModules\v1\Post\Database\Seeders;

use App\Modules\TenantModules\v1\Post\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        Post::create(['name' => 'Sample Post']);

        // Uncomment to use factory if available
        // Post::factory()->count(10)->create();
    }
}
