<?php

namespace Tests\Feature;

use App\Modules\BaseModules\v1\Role\Models\Role;
use App\Modules\BaseModules\v1\RolePermission\Models\RolePermission;
use App\Modules\BaseModules\v1\User\Models\UserAccount;
use App\Modules\BaseModules\v1\UserRole\Models\UserRole;
use App\Modules\CentralModule\v1\AppModule\Models\AppModule;
use App\Modules\CentralModule\v1\AppModuleFeature\Models\AppModuleFeature;
use App\Services\CompanyAccessProvisioner;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CompanyAccessTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Artisan::call('migrate', ['--database' => 'company', '--path' => 'database/module_migrations/master', '--force' => true]);
        Artisan::call('migrate', ['--database' => 'central', '--path' => 'database/migrations', '--force' => true]);
    }

    public function test_access_seeders_create_roles_permissions_and_developer_account(): void
    {
        $admin = new UserAccount;
        $admin->forceFill([
            'name' => 'Company Owner',
            'email' => 'owner@example.test',
            'username' => 'owner',
            'user_type' => 'admin',
            'password' => 'Password123!',
            'status' => 'active',
        ])->save();

        /** @var CompanyAccessProvisioner $access */
        $access = app(CompanyAccessProvisioner::class);
        $access->seedCentral();
        $access->seedCompany('company-1');

        $this->assertSame(10, AppModule::query()->count());
        $this->assertSame(122, AppModuleFeature::query()->count());
        $this->assertSame(13, Role::query()->count());

        $developer = UserAccount::query()->where('email', 'developer@company.local')->firstOrFail();

        $this->assertSame('admin', $developer->user_type);
        $this->assertSame('active', $developer->status);
        $this->assertSame('company-1', $developer->company_id);
        $this->assertTrue(Hash::check('Password123!', $developer->password));
        $this->assertTrue($developer->hasRoleCode('DEVELOPER'));
        $this->assertTrue($developer->hasPermission('SALES_VIEW'));

        $this->assertSame(
            AppModuleFeature::query()->count(),
            RolePermission::query()
                ->where('role_id', Role::query()->where('code', 'DEVELOPER')->value('id'))
                ->where('is_allowed', true)
                ->count(),
        );

        $this->assertTrue($admin->fresh()->hasRoleCode('ADMIN'));
    }

    public function test_access_seeders_are_idempotent(): void
    {
        /** @var CompanyAccessProvisioner $access */
        $access = app(CompanyAccessProvisioner::class);
        $access->seedCentral();
        $access->seedCompany('company-1');

        $permissionCount = RolePermission::query()->count();

        $access->seedCentral();
        $access->seedCompany('company-1');
        $access->seedCompany('company-1');

        $this->assertSame(1, UserAccount::query()->where('email', 'developer@company.local')->count());
        $this->assertSame(1, UserRole::query()->count());
        $this->assertSame(122, AppModuleFeature::query()->count());
        $this->assertSame($permissionCount, RolePermission::query()->count());
    }
}
