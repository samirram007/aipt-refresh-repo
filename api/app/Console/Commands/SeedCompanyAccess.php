<?php

namespace App\Console\Commands;

use App\Modules\BaseModules\v1\Role\Models\Role;
use App\Modules\BaseModules\v1\RolePermission\Models\RolePermission;
use App\Modules\BaseModules\v1\User\Models\UserAccount;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Services\CompanyAccessProvisioner;
use App\Services\TenantProvisioner;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class SeedCompanyAccess extends Command
{
    protected $signature = 'access:seed {--slug=}';

    protected $description = 'Seed app modules/features, roles, permissions and the developer account for every company';

    public function handle(TenantProvisioner $provisioner, CompanyAccessProvisioner $access): int
    {
        $this->info('Seeding central modules and features...');
        $access->seedCentral();

        $companies = Company::query()
            ->whereNotNull('database_name')
            ->when($this->option('slug'), fn ($query, $slug) => $query->where('slug', $slug))
            ->get();

        foreach ($companies as $company) {
            try {
                $summary = [];

                $provisioner->withCompanyDatabase($company, function () use ($company, $access, &$summary) {
                    Artisan::call('migrate', [
                        '--database' => 'company',
                        '--path' => 'database/module_migrations/master',
                        '--force' => true,
                    ]);

                    $developer = $access->seedCompany((string) $company->id);

                    $summary = [
                        'roles' => Role::query()->count(),
                        'permissions' => RolePermission::query()->count(),
                        'developer' => $developer->email,
                        'has_role' => UserAccount::query()
                            ->whereKey($developer->id)
                            ->whereHas('roles', fn ($query) => $query->where('code', 'DEVELOPER'))
                            ->exists(),
                    ];
                });

                $this->info("Seeded access for {$company->name} ({$company->code}): roles={$summary['roles']}, permissions={$summary['permissions']}, developer={$summary['developer']} (".($summary['has_role'] ? 'linked' : 'missing').')');
            } catch (\Throwable $e) {
                $this->warn("Skipped {$company->name}: {$e->getMessage()}");
            }
        }

        $this->info('Done.');

        return self::SUCCESS;
    }
}
