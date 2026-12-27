<?php

namespace Tests\Feature;

use App\Modules\CentralModule\v1\Platform\Database\Seeders\PlatformUserSeeder;
use App\Modules\CentralModule\v1\Platform\Models\PlatformUser;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class PlatformUserTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Artisan::call('migrate', [
            '--database' => 'central',
            '--path' => 'database/migrations',
            '--force' => true,
        ]);
    }

    public function test_platform_user_model_uses_the_central_database(): void
    {
        $admin = new PlatformUser;

        $this->assertSame('central', $admin->getConnectionName());
        $this->assertSame('platform_users', $admin->getTable());
    }

    public function test_platform_user_can_login_and_fetch_profile_with_camel_case_payload(): void
    {
        $admin = PlatformUser::query()->create([
            'name' => 'Root Admin',
            'email' => 'root@platform.test',
            'password' => 'secret123',
            'is_active' => true,
        ]);

        $login = $this->postJson('/api/v1/platform/auth/login', [
            'email' => 'root@platform.test',
            'password' => 'secret123',
        ])->assertStatus(200)->json();

        $this->assertNotEmpty($login['token']);
        $this->assertSame($admin->id, $login['admin']['id']);
        $this->assertSame('root@platform.test', $login['admin']['email']);
        $this->assertTrue($login['admin']['isActive']);
        $this->assertArrayHasKey('createdAt', $login['admin']);
        $this->assertArrayNotHasKey('is_active', $login['admin']);

        $this->withHeader('Authorization', 'Bearer '.$login['token'])
            ->getJson('/api/v1/platform/auth/me')
            ->assertStatus(200)
            ->assertJsonPath('admin.id', $admin->id)
            ->assertJsonPath('admin.email', 'root@platform.test');
    }

    public function test_platform_user_login_rejects_invalid_and_inactive_accounts(): void
    {
        PlatformUser::query()->create([
            'name' => 'Inactive Admin',
            'email' => 'inactive@platform.test',
            'password' => 'secret123',
            'is_active' => false,
        ]);

        $this->postJson('/api/v1/platform/auth/login', [
            'email' => 'inactive@platform.test',
            'password' => 'wrong-password',
        ])->assertStatus(401);

        $this->postJson('/api/v1/platform/auth/login', [
            'email' => 'inactive@platform.test',
            'password' => 'secret123',
        ])->assertStatus(403);
    }

    public function test_platform_user_seeder_uses_platform_config(): void
    {
        config()->set('platform.admin.email', 'seeded@platform.test');
        config()->set('platform.admin.password', 'seeded123');
        config()->set('platform.admin.name', 'Seeded Admin');

        $this->seed(PlatformUserSeeder::class);

        $admin = PlatformUser::query()->where('email', 'seeded@platform.test')->firstOrFail();
        $this->assertSame('Seeded Admin', $admin->name);
        $this->assertTrue($admin->is_active);
        $this->assertNotSame('seeded123', $admin->getRawOriginal('password'));
    }
}
