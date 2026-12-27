<?php

namespace App\Modules\CentralModule\v1\Platform\Database\Seeders;

use App\Modules\CentralModule\v1\Platform\Models\PlatformUser;
use Illuminate\Database\Seeder;

/**
 * Seeds the first platform admin. Values come from config/platform.php and
 * fall back to local demo credentials so a fresh database can log in.
 */
class PlatformUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) (config('platform.admin.email') ?: 'admin@platform.local');
        $password = (string) (config('platform.admin.password') ?: 'Password123!');

        if ($email === '' || $password === '') {
            return;
        }

        PlatformUser::query()->updateOrCreate(
            ['email' => strtolower($email)],
            [
                'name' => (string) config('platform.admin.name', 'Platform Admin'),
                'role' => 'admin',
                'password' => $password,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        $this->command?->info("Platform admin: {$email}");
    }
}
