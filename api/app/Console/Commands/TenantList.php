<?php

namespace App\Console\Commands;

use App\Modules\CentralModule\v1\Company\Models\Company;
use Illuminate\Console\Command;

class TenantList extends Command
{
    protected $signature = 'tenant:list';

    protected $description = 'List all tenant organizations';

    public function handle(): int
    {
        $organizations = Company::all();

        $this->table(
            ['ID', 'Name', 'Slug', 'Schema', 'Plan', 'Status', 'Created'],
            $organizations->map(fn ($org) => [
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
