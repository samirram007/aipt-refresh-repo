<?php

namespace App\Console\Commands;

use App\Modules\BaseModules\v1\VoucherClassification\Database\Seeders\VoucherClassificationSeeder;
use App\Modules\BaseModules\v1\VoucherConfig\Database\Seeders\VoucherClassSeeder;
use App\Modules\BaseModules\v1\VoucherType\Database\Seeders\VoucherTypeSeeder;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Services\TenantProvisioner;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class SeedVoucherClasses extends Command
{
    protected $signature = 'voucher:seed-classes {--slug=}';

    protected $description = 'Seed default voucher types, classifications, classes and published configs into tenant company databases';

    public function handle(TenantProvisioner $provisioner): int
    {
        $companies = Company::query()
            ->whereNotNull('database_name')
            ->when($this->option('slug'), fn ($query, $slug) => $query->where('slug', $slug))
            ->get();

        foreach ($companies as $company) {
            try {
                $provisioner->withCompanyDatabase($company, function () {
                    Artisan::call('migrate', [
                        '--database' => 'company',
                        '--path' => 'database/module_migrations/master',
                        '--force' => true,
                    ]);
                    (new VoucherTypeSeeder)->run();
                    (new VoucherClassificationSeeder)->run();
                    (new VoucherClassSeeder)->run();
                });

                $this->info("Seeded voucher setup for company {$company->id} ({$company->name}).");
            } catch (\Throwable $e) {
                $this->warn("Skipped {$company->name}: {$e->getMessage()}");
            }
        }

        $this->info('Done.');

        return self::SUCCESS;
    }
}
