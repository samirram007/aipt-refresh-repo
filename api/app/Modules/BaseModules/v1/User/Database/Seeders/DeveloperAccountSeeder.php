<?php

namespace App\Modules\BaseModules\v1\User\Database\Seeders;

use App\Modules\BaseModules\v1\Role\Database\Seeders\RoleSeeder;
use App\Modules\BaseModules\v1\Role\Models\Role;
use App\Modules\BaseModules\v1\User\Models\UserAccount;
use App\Modules\BaseModules\v1\UserRole\Models\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DeveloperAccountSeeder extends Seeder
{
    public function run(?string $companyId = null): UserAccount
    {
        $developerRole = Role::query()->where('code', 'DEVELOPER')->first();

        if (! $developerRole) {
            (new RoleSeeder)->run();
            $developerRole = Role::query()->where('code', 'DEVELOPER')->firstOrFail();
        }

        $email = strtolower(trim((string) config('platform.company_developer.email', 'developer@company.local')));
        $name = trim((string) config('platform.company_developer.name', 'Developer')) ?: 'Developer';
        $password = (string) config('platform.company_developer.password', 'Password123!');

        $user = UserAccount::query()->where('email', $email)->first();

        if (! $user) {
            $user = new UserAccount;
            $user->forceFill([
                'name' => $name,
                'email' => $email,
                'username' => $this->uniqueUsername(Str::before($email, '@')),
                'user_type' => 'admin',
                'password' => $password,
                'status' => 'active',
                'email_verified_at' => now(),
                'company_id' => $companyId,
            ])->save();
        } else {
            $updates = [];

            if ($companyId && ! $user->company_id) {
                $updates['company_id'] = $companyId;
            }

            if ($user->status !== 'active') {
                $updates['status'] = 'active';
            }

            if ($user->name !== $name) {
                $updates['name'] = $name;
            }

            if ($updates !== []) {
                $user->forceFill($updates)->save();
            }
        }

        UserRole::query()->firstOrCreate([
            'user_id' => $user->id,
            'role_id' => $developerRole->id,
        ]);

        return $user;
    }

    private function uniqueUsername(string $base): string
    {
        $base = trim($base) ?: 'developer';
        $candidate = $base;
        $counter = 1;

        while (UserAccount::query()->where('username', $candidate)->exists()) {
            $candidate = $base.$counter;
            $counter++;
        }

        return $candidate;
    }
}
