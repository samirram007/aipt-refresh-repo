<?php

namespace App\Console\Commands;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Modules\TenantTransactional\v1\Integrations\Events\OutboxProcessor;
use App\Services\TenantDatabaseManager;
use Illuminate\Console\Command;

class IntegrationProcessOutbox extends Command
{
    protected $signature = 'integration:process-outbox
        {--limit=100}
        {--organization-id=}
        {--company-id=}
        {--fiscal-year-id=}';

    protected $description = 'Publish pending integration outbox events and retry failures across tenant company contexts';

    public function __construct(
        private TenantDatabaseManager $tenants,
        private OutboxProcessor $processor,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $limit = (int) $this->option('limit');
        $processed = 0;
        $failed = 0;

        $organizationsQuery = Company::query()->where('status', 'active');

        if ($this->option('organization-id')) {
            $organizationsQuery->where('id', $this->option('organization-id'));
        }

        foreach ($organizationsQuery->get() as $organization) {
            $companiesQuery = PlatformCompany::query()
                ->where('company_id', $organization->id)
                ->where('is_active', true);

            if ($this->option('company-id')) {
                $companiesQuery->where('id', $this->option('company-id'));
            }

            foreach ($companiesQuery->get() as $company) {
                $result = $this->tenants->runInContext(
                    $organization,
                    (string) $company->id,
                    $this->option('fiscal-year-id') ?: null,
                    fn () => $this->processor->process($limit),
                );

                $processed += (int) ($result['processed'] ?? 0);
                $failed += (int) ($result['failed'] ?? 0);
            }
        }

        $this->info("Processed: {$processed}, Failed: {$failed}");

        return self::SUCCESS;
    }
}
