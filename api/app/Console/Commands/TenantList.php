<?php

namespace App\Console\Commands;

use App\Modules\CentralModule\v1\Company\Models\Company;
use Illuminate\Console\Command;

class TenantList extends Command
{
    protected $signature = 'tenant:list';

    protected $description = 'List all tenant tenants';

    public function handle(): int
    {
        $tenants = Company::all();

        $this->table(
            ['ID', 'Name', 'Slug', 'Schema', 'Plan', 'Status', 'Created'],
            $tenants->map(fn ($org) => [
                $org->id,
                $org->name,
                $org->slug,
                $org->schema_name,
                $org->plan,
                $org->status,
                $org->created_at?->format('Y-m-d H:i:s'),
            ])->toArray()
        );

        return 0;
    }
}
