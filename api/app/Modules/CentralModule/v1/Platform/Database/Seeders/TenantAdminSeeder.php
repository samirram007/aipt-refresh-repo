<?php

namespace App\Modules\CentralModule\v1\Platform\Database\Seeders;

use App\Modules\CentralModule\v1\Platform\Models\PlatformUser;
use Illuminate\Database\Seeder;

class TenantAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('tenant.admin.email');
        $password = config('tenant.admin.password');

        if (! is_string($email) || $email === '' || ! is_string($password) || $password === '') {
            return;
        }

        PlatformUser::query()->updateOrCreate(
            ['email' => strtolower($email)],
            [
                'name' => (string) config('tenant.admin.name', 'Tenant Admin'),
                'password' => $password,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
    }
}
