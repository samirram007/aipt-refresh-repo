<?php

namespace App\Modules\CentralModule\v1\Platform\Services;

use App\Modules\BaseModules\v1\User\Models\User;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyModule;
use App\Modules\CentralModule\v1\Company\Models\FiscalYearRegistry;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Company\Services\CompanyService;
use App\Modules\CentralModule\v1\Platform\Models\PlatformUser;
use App\Services\TenantProvisioner;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PlatformUserService
{
    public function __construct(
        private CompanyService $companies,
        private TenantProvisioner $provisioner,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function dashboard(): array
    {
        $recent = Company::query()
            ->with(['companies', 'modules'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(fn (Company $tenant) => $this->companySummary($tenant))
            ->values()
            ->all();

        return [
            'stats' => [
                'companiesTotal' => Company::query()->count(),
                'companiesActive' => Company::query()->where('status', 'active')->count(),
                'companiesSuspended' => Company::query()->where('status', 'suspended')->count(),
                'companiesProvisioning' => Company::query()->where('status', 'provisioning')->count(),
                'subCompaniesTotal' => PlatformCompany::query()->count(),
                'modulesEnabled' => CompanyModule::query()->where('is_enabled', true)->count(),
                'fiscalYearsTotal' => FiscalYearRegistry::query()->count(),
                'fiscalYearsOpen' => FiscalYearRegistry::query()->where('status', 'open')->where('is_active', true)->count(),
                'platformAdminsTotal' => PlatformUser::query()->count(),
            ],
            'recentCompanies' => $recent,
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{data: array<int, array<string, mixed>>, meta: array<string, int>}
     */
    public function listCompanies(array $filters = []): array
    {
        $query = Company::query()->with(['companies', 'modules']);

        $search = trim((string) ($filters['search'] ?? ''));

        if ($search !== '') {
            $needle = '%'.strtolower($search).'%';

            $query->where(function ($builder) use ($needle) {
                foreach (['name', 'slug', 'owner_email', 'tenant_database', 'subdomain'] as $column) {
                    $builder->orWhereRaw('LOWER('.$column.') LIKE ?', [$needle]);
                }
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', (string) $filters['status']);
        }

        if (! empty($filters['plan'])) {
            $query->where('plan', (string) $filters['plan']);
        }

        $sortable = ['name', 'status', 'plan', 'created_at'];
        $sortBy = in_array($filters['sortBy'] ?? '', $sortable, true) ? (string) $filters['sortBy'] : 'created_at';
        $sortDir = strtolower((string) ($filters['sortDir'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';
        $perPage = min(100, max(1, (int) ($filters['perPage'] ?? 10)));
        $page = max(1, (int) ($filters['page'] ?? 1));

        $paginator = $query->orderBy($sortBy, $sortDir)->paginate($perPage, ['*'], 'page', $page);

        $data = collect($paginator->items())
            ->map(fn (Company $tenant) => $this->companySummary($tenant))
            ->values()
            ->all();

        return [
            'data' => $data,
            'meta' => [
                'currentPage' => $paginator->currentPage(),
                'lastPage' => $paginator->lastPage(),
                'perPage' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function companyDetail(Company $tenant): array
    {
        $tenant->loadMissing(['companies', 'modules', 'users']);

        $domains = [];

        $companies = $tenant->companies
            ->sortBy('name')
            ->map(fn (PlatformCompany $company) => $this->companyPayload($company))
            ->values()
            ->all();

        $tenants = $tenant->users
            ->map(fn ($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'createdAt' => $user->created_at?->toISOString(),
            ])
            ->values()
            ->all();

        return array_merge($this->companySummary($tenant), [
            'domains' => [],
            'companies' => $companies,
            'modules' => $this->modulePayloads($tenant),
            'tenants' => $tenants,
        ]);
    }

    /**
     * Create a tenant, its owner and its real database, then return the detail.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function createTenant(array $data): array
    {
        $slug = Str::slug((string) $data['slug']);

        if ($slug === '' || Company::withTrashed()->where('slug', $slug)->exists()) {
            abort(422, 'The tenant slug has already been taken.');
        }

        if (User::query()->where('email', (string) $data['ownerEmail'])->exists()) {
            abort(422, 'The owner email has already been taken.');
        }

        $tenant = Company::query()->create([
            'name' => (string) $data['name'],
            'slug' => $slug,
            'subdomain' => $slug,
            'schema_name' => 'public',
            'plan' => (string) ($data['plan'] ?? 'starter'),
            'status' => 'active',
            'fiscal_year' => null,
            'owner_name' => (string) $data['ownerName'],
            'owner_email' => (string) $data['ownerEmail'],
            'settings' => (array) ($data['settings'] ?? []),
            'is_group_company' => false,
        ]);

        $owner = User::query()->create([
            'name' => (string) $data['ownerName'],
            'email' => (string) $data['ownerEmail'],
            'password' => (string) ($data['ownerPassword'] ?? Str::random(16)),
            'domain' => $tenant->subdomain,
            'role' => 'admin',
        ]);

        $tenant->update(['tenant_id' => $owner->id]);

        $fiscalYear = (int) ($data['fiscalYear'] ?? date('Y'));

        try {
            $this->provisioner->provision($tenant, $owner, [
                'fiscalYear' => $fiscalYear,
                'domain' => $data['domain'] ?? null,
            ]);
        } catch (\Throwable $exception) {
            try {
                $this->provisioner->deprovision($tenant);
            } catch (\Throwable) {
                // Best-effort cleanup; report the provisioning error below.
            }

            $owner->delete();
            $tenant->forceDelete();

            abort(422, 'Tenant provisioning failed: '.$exception->getMessage());
        }

        return $this->companyDetail($tenant->fresh());
    }

    /**
     * Remove a tenant, its databases and its tenant users.
     */
    public function deleteTenant(Company $tenant): void
    {
        $this->provisioner->deprovision($tenant);

        User::query()->where('domain', $tenant->subdomain)->delete();

        $tenant->forceDelete();
    }

    /**
     * @return array<string, mixed>
     */
    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function createFiscalYear(Company $tenant, PlatformCompany $company, array $data): array
    {
        $year = isset($data['year']) ? (int) $data['year'] : (int) date('Y');
        $name = isset($data['name']) && $data['name'] !== ''
            ? (string) $data['name']
            : 'FY '.$year;
        $startDate = isset($data['start_date']) && $data['start_date'] !== ''
            ? (string) $data['start_date']
            : sprintf('%04d-01-01', $year);
        $endDate = isset($data['end_date']) && $data['end_date'] !== ''
            ? (string) $data['end_date']
            : sprintf('%04d-12-31', $year);
        $status = isset($data['status']) ? (string) $data['status'] : 'open';
        $isActive = isset($data['isActive']) ? (bool) $data['isActive'] : true;

        $exists = FiscalYearRegistry::query()
            ->where('company_id', $company->id)
            ->where('name', $name)
            ->exists();

        if ($exists) {
            abort(422, 'This fiscal year already exists for the company.');
        }

        $registry = $this->provisioner->provisionFiscalYear(
            $tenant,
            $company,
            $year,
            $status,
            $isActive,
            $startDate,
            $endDate,
        );

        return $this->fiscalYearPayload($registry);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function updateFiscalYear(FiscalYearRegistry $fiscalYear, array $data): array
    {
        if (array_key_exists('isActive', $data) && $data['isActive']) {
            FiscalYearRegistry::query()
                ->where('company_id', $fiscalYear->company_id)
                ->where('id', '!=', $fiscalYear->id)
                ->update(['is_active' => false]);
        }

        if (array_key_exists('status', $data)) {
            $fiscalYear->status = (string) $data['status'];
        }

        if (array_key_exists('isActive', $data)) {
            $fiscalYear->is_active = (bool) $data['isActive'];
        }

        $fiscalYear->save();

        return $this->fiscalYearPayload($fiscalYear->fresh());
    }

    /**
     * @return array<string, mixed>
     */
    public function fiscalYearPayload(FiscalYearRegistry $fiscalYear): array
    {
        return [
            'id' => $fiscalYear->id,
            'name' => $fiscalYear->name,
            'schemaName' => $fiscalYear->schema_name ?: 'fy_'.str_replace('-', '_', (string) $fiscalYear->fiscal_year_id),
            'startDate' => $fiscalYear->start_date?->toDateString(),
            'endDate' => $fiscalYear->end_date?->toDateString(),
            'status' => $fiscalYear->status,
            'isActive' => (bool) $fiscalYear->is_active,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function updateCompany(Company $tenant, array $data): array
    {
        $map = [
            'name' => 'name',
            'plan' => 'plan',
            'status' => 'status',
            'fiscalYear' => 'fiscal_year',
            'ownerName' => 'owner_name',
            'ownerEmail' => 'owner_email',
        ];

        foreach ($map as $input => $column) {
            if (array_key_exists($input, $data)) {
                $tenant->{$column} = $data[$input];
            }
        }

        if (array_key_exists('settings', $data)) {
            $tenant->settings = array_merge((array) ($tenant->settings ?? []), (array) $data['settings']);
        }

        $tenant->save();

        return $this->companyDetail($tenant->fresh());
    }

    /**
     * Remove a sub-company of a tenant. Database connections, fiscal years,
     * module overrides and user access rows are removed by cascade.
     */
    public function deleteCompany(PlatformCompany $company): void
    {
        $company->delete();
    }

    /**
     * @return array<string, mixed>
     */
    public function updateModule(Company $tenant, string $module, bool $enabled): array
    {
        foreach ($tenant->companies as $company) {
            CompanyModule::query()->updateOrCreate(
                [
                    'company_id' => $company->id,
                    'module' => $module,
                ],
                [
                    'is_enabled' => $enabled,
                ],
            );
        }

        return $this->modulePayload($module, $tenant);
    }

    /**
     * @return array<string, mixed>
     */
    public function companyPayload(PlatformCompany $company): array
    {
        $fiscalYears = $company->relationLoaded('fiscalYears')
            ? $company->fiscalYears
            : $company->fiscalYears()->orderBy('start_date')->get();
        $primaryDomain = $company->subdomain;

        return [
            'id' => $company->id,
            'tenantId' => $company->company_id,
            'name' => $company->name,
            'code' => $company->code,
            'currency' => $company->currency,
            'isActive' => (bool) $company->is_active,
            'subdomain' => $company->subdomain,
            'domain' => $primaryDomain,
            'domains' => [],
            'fiscalYears' => $fiscalYears
                ->sortBy('start_date')
                ->map(fn (FiscalYearRegistry $fiscalYear) => $this->fiscalYearPayload($fiscalYear))
                ->values()
                ->all(),
            'createdAt' => $company->created_at?->toISOString(),
            'updatedAt' => $company->updated_at?->toISOString(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function adminPayload(PlatformUser $admin): array
    {
        return [
            'id' => $admin->id,
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => $admin->role ?? 'admin',
            'isActive' => (bool) $admin->is_active,
            'emailVerifiedAt' => $admin->email_verified_at?->toISOString(),
            'createdAt' => $admin->created_at?->toISOString(),
            'updatedAt' => $admin->updated_at?->toISOString(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function companySummary(Company $tenant): array
    {
        $primary = null;

        $companiesCount = $tenant->relationLoaded('companies')
            ? $tenant->companies->count()
            : $tenant->companies()->count();

        $enabledModulesCount = $tenant->relationLoaded('modules')
            ? $tenant->modules->where('is_enabled', true)->count()
            : $tenant->modules()->where('is_enabled', true)->count();

        return [
            'id' => $tenant->id,
            'name' => $tenant->name,
            'slug' => $tenant->slug,
            'subdomain' => $tenant->subdomain,
            'tenantDatabase' => $tenant->tenant_database,
            'schemaName' => $tenant->schema_name,
            'plan' => $tenant->plan,
            'status' => $tenant->status,
            'fiscalYear' => $tenant->fiscal_year,
            'settings' => (array) ($tenant->settings ?? []),
            'ownerName' => $tenant->owner_name,
            'ownerEmail' => $tenant->owner_email,
            'primaryDomain' => $tenant->subdomain,
            'domainsCount' => 0,
            'companiesCount' => $companiesCount,
            'enabledModulesCount' => $enabledModulesCount,
            'createdAt' => $tenant->created_at?->toISOString(),
            'updatedAt' => $tenant->updated_at?->toISOString(),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function modulePayloads(Company $tenant): array
    {
        $companyIds = $tenant->companies->pluck('id');
        $modules = CompanyModule::query()
            ->whereIn('company_id', $companyIds)
            ->get()
            ->keyBy('module');

        $defaults = array_keys((array) config('platform.module_labels', []));
        $keys = collect($defaults)
            ->merge($modules->keys()->all())
            ->unique()
            ->values();

        return $keys
            ->map(fn (string $module) => $this->modulePayload($module, $tenant, $modules))
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function modulePayload(string $module, Company $tenant, $modules = null): array
    {
        $records = $modules instanceof Collection
            ? $modules
            : $tenant->modules->keyBy('module');

        /** @var CompanyModule|null $record */
        $record = $records->get($module);

        return [
            'key' => $module,
            'label' => (string) config('platform.module_labels.'.$module, Str::headline($module)),
            'enabled' => (bool) ($record?->is_enabled ?? false),
            'default' => in_array($module, (array) config('platform.default_modules', []), true),
        ];
    }
}
