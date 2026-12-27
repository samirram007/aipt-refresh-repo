<?php

namespace App\Console\Commands;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Services\TenantProvisioner;
use Illuminate\Console\Command;

class TenantDelete extends Command
{
    protected $signature = 'tenant:delete {slug} {--force}';

    protected $description = 'Delete a tenant organization and all of its company databases';

    public function __construct(private TenantProvisioner $provisioner)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $slug = $this->argument('slug');
        $organization = Company::query()->where('slug', $slug)->first();

        if (! $organization) {
            $this->error("Company with slug '{$slug}' not found.");

            return self::FAILURE;
        }

        if (! $this->option('force') && ! $this->confirm("Are you sure you want to delete tenant '{$organization->name}' and all company databases?")) {
            return self::FAILURE;
        }

        try {
            $this->provisioner->deprovision($organization);
            $organization->delete();
        } catch (\Throwable $exception) {
            $this->error('Failed to delete tenant: '.$exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Tenant '{$organization->name}' deleted.");

        return self::SUCCESS;
    }
}
