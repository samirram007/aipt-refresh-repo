<?php

namespace App\Console\Commands;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Services\TenantProvisioner;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class TenantCreate extends Command
{
    protected $signature = 'tenant:create {name} {slug} {--owner-email=} {--owner-name=}';

    protected $description = 'Create a new tenant organization with its own schema';

    public function handle(): int
    {
        $name = $this->argument('name');
        $slug = $this->argument('slug');
        $provisioner = app(TenantProvisioner::class);
        $database = $provisioner->databaseNameFor($slug);

        if (Company::where('slug', $slug)->exists()) {
            $this->error("Company with slug '{$slug}' already exists.");

            return 1;
        }

        $organization = Company::create([
            'name' => $name,
            'slug' => $slug,
            'subdomain' => Str::lower($slug),
            'schema_name' => 'public',
            'tenant_database' => $database,
            'owner_email' => $this->option('owner-email'),
            'owner_name' => $this->option('owner-name'),
            'status' => 'active',
        ]);

        $this->info("Tenant '{$name}' created with database '{$database}' (public schema).");
        $this->info("Company ID: {$organization->id}");
        $this->info('Run the registration flow or tenant:migrate to provision company databases and fiscal schemas.');

        return 0;
    }
}
