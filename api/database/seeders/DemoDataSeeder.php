<?php

namespace Database\Seeders;

use App\Modules\BaseModules\v1\VoucherClassification\Database\Seeders\VoucherClassificationSeeder;
use App\Modules\BaseModules\v1\VoucherConfig\Database\Seeders\VoucherClassSeeder;
use App\Modules\BaseModules\v1\VoucherType\Database\Seeders\VoucherTypeSeeder;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Platform\Models\PlatformUser;
use App\Modules\TransactionModules\v1\Taxation\Database\Seeders\TaxationDemoSeeder;
use App\Services\CompanyAccessProvisioner;
use App\Services\TenantProvisioner;
use Illuminate\Database\Seeder;

/**
 * Demo platform users and voucher setup for every existing company database.
 * Safe to re-run.
 */
class DemoDataSeeder extends Seeder
{
    private const DEMO_PASSWORD = 'Password123!';

    public function run(TenantProvisioner $provisioner, CompanyAccessProvisioner $access): void
    {
        $access->seedCentral();

        foreach ([
            ['email' => 'developer@platform.local', 'name' => 'Platform Developer', 'role' => 'developer'],
            ['email' => 'ops@platform.local', 'name' => 'Platform Maintainer', 'role' => 'maintainer'],
        ] as $user) {
            PlatformUser::query()->updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'role' => $user['role'],
                    'password' => self::DEMO_PASSWORD,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ],
            );
        }

        $companies = Company::query()
            ->whereNotNull('database_name')
            ->orderBy('name')
            ->get();

        foreach ($companies as $company) {
            try {
                $provisioner->withCompanyDatabase($company, function () use ($company, $access) {
                    (new VoucherTypeSeeder)->run();
                    (new VoucherClassificationSeeder)->run();
                    (new VoucherClassSeeder)->run();
                    (new TaxationDemoSeeder((string) $company->id))->run();
                    $access->seedCompany((string) $company->id);
                });
                $this->command?->info("Seeded voucher demo data and access rules for {$company->name} ({$company->code}).");
            } catch (\Throwable $e) {
                $this->command?->warn("Skipped {$company->name}: {$e->getMessage()}");
            }
        }

        $this->command?->info('Demo platform users and voucher demo data are ready.');
        $this->command?->info('Tenant user password: '.self::DEMO_PASSWORD);
    }
}
