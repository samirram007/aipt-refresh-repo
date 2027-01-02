<?php

namespace App\Modules\CentralModule\v1\Platform\Services;

use App\Modules\BaseModules\v1\User\Models\User;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyModule;
use App\Modules\CentralModule\v1\Company\Services\CompanyService;
use App\Modules\CentralModule\v1\Platform\Contracts\PlatformUserServiceInterface;
use App\Modules\CentralModule\v1\Platform\Models\PlatformUser;
use App\Modules\CentralModule\v1\Tenant\Models\Tenant;
use App\Services\TenantProvisioner;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PlatformUserService implements PlatformUserServiceInterface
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
            ->whereNotIn('tenant_id', Company::query()->select('id'))
            ->with(['companies', 'modules'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(fn (Company $tenant) => $this->companySummary($tenant))
            ->values()
            ->all();

        $fiscalYears = Company::query()
            ->whereNotNull('database_name')
            ->where('database_name', '!=', '')
            ->get()
            ->flatMap(fn (Company $company) => $this->companies->fiscalYearsFor($company));

        return [
            'stats' => [
                'companiesTotal' => Company::query()->whereNotIn('tenant_id', Company::query()->select('id'))->count(),
                'companiesActive' => Company::query()->whereNotIn('tenant_id', Company::query()->select('id'))->where('status', 'active')->count(),
                'companiesSuspended' => Company::query()->whereNotIn('tenant_id', Company::query()->select('id'))->where('status', 'suspended')->count(),
                'companiesProvisioning' => Company::query()->whereNotIn('tenant_id', Company::query()->select('id'))->where('status', 'provisioning')->count(),
                'subCompaniesTotal' => Company::query()->whereIn('tenant_id', Company::query()->select('id'))->count(),
                'modulesEnabled' => CompanyModule::query()->where('is_enabled', true)->count(),
                'fiscalYearsTotal' => $fiscalYears->count(),
                'fiscalYearsOpen' => $fiscalYears->where('status', 'open')->where('isActive', true)->count(),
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
        $query = Company::query()->whereNotIn('tenant_id', Company::query()->select('id'))->with(['companies', 'modules']);

        $search = trim((string) ($filters['search'] ?? ''));

        if ($search !== '') {
            $needle = '%'.strtolower($search).'%';

            $query->where(function ($builder) use ($needle) {
                foreach (['name', 'slug', 'owner_email', 'database_name', 'subdomain'] as $column) {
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
            ->map(fn (Company $company) => $this->companyPayload($company))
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

        $settings = (array) ($data['settings'] ?? []);
        $timezone = $this->normalizeTimezone($data['timezone'] ?? ($settings['timezone'] ?? null));
        $settings['timezone'] = $timezone;

        $domain = isset($data['domain']) && trim((string) $data['domain']) !== ''
            ? Str::lower(trim((string) $data['domain']))
            : $slug.'.'.strtolower((string) config('platform.domain', 'localhost'));

        if (Company::withTrashed()->where('domain', $domain)->exists()) {
            abort(422, 'The domain has already been taken.');
        }

        $owner = User::query()->create([
            'name' => (string) $data['ownerName'],
            'email' => (string) $data['ownerEmail'],
            'password' => (string) ($data['ownerPassword'] ?? Str::random(16)),
            'domain' => $domain,
            'role' => 'admin',
        ]);

        $tenant = Company::query()->create([
            'tenant_id' => $owner->id,
            'name' => (string) $data['name'],
            'code' => strtoupper(Str::slug((string) $data['name'], '')) ?: 'TENANT',
            'slug' => $slug,
            'subdomain' => $slug,
            'domain' => $domain,
            'schema_name' => 'public',
            'plan' => (string) ($data['plan'] ?? 'starter'),
            'status' => 'active',
            'fiscal_year' => null,
            'owner_name' => (string) $data['ownerName'],
            'owner_email' => (string) $data['ownerEmail'],
            'settings' => $settings,
        ]);

        $fiscalYear = (int) ($data['fiscalYear'] ?? date('Y'));
        $companyCode = $this->uniqueCompanyCode((string) $data['name']);

        try {
            $this->companies->create($tenant, [
                'name' => (string) $data['name'],
                'code' => $companyCode,
                'currency' => (string) ($settings['currency'] ?? 'USD'),
                'timezone' => $timezone,
                'fiscalYear' => $fiscalYear,
                'isActive' => true,
            ], $owner);
        } catch (\Throwable $exception) {
            try {
                $this->provisioner->deprovision($tenant);
            } catch (\Throwable) {
                // Best-effort cleanup; report the provisioning error below.
            }

            Company::query()->where('tenant_id', $tenant->id)->forceDelete();
            $owner->delete();
            $tenant->forceDelete();

            abort(422, 'Tenant provisioning failed: '.$exception->getMessage());
        }

        return $this->companyDetail($tenant->fresh());
    }

    private function uniqueCompanyCode(string $name): string
    {
        $base = strtoupper(Str::slug($name, '')) ?: 'MAIN';
        $base = substr($base, 0, 12);
        $code = $base;
        $suffix = 2;

        while (Company::query()->where('tenant_id', $code)->exists()) {
            $code = $base.'-'.$suffix;
            $suffix++;
        }

        return $code;
    }

    /**
     * Remove a tenant, its databases and its tenant users.
     */
    public function deleteTenant(Company $tenant): void
    {
        $this->provisioner->deprovision($tenant);

        User::query()->where('email', (string) $tenant->owner_email)->delete();

        $tenant->forceDelete();
    }

    /**
     * @return array<string, mixed>
     */
    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function createFiscalYear(Company $tenant, Company $company, array $data): array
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

        $exists = collect($this->companies->fiscalYearsFor($company))
            ->contains(fn (array $fiscalYear) => ($fiscalYear['name'] ?? null) === $name);

        if ($exists) {
            abort(422, 'This fiscal year already exists for the company.');
        }

        $fiscalYear = $this->provisioner->provisionFiscalYear(
            $tenant,
            $company,
            $year,
            $status,
            $isActive,
            $startDate,
            $endDate,
            $name,
        );

        return $this->companies->fiscalYearPayload($fiscalYear);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function updateFiscalYear(Company $company, string $fiscalYearId, array $data): array
    {
        $fiscalYear = $this->companies->updateFiscalYear($company, $fiscalYearId, $data);

        return $this->companies->fiscalYearPayload($fiscalYear);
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

        $settings = array_merge((array) ($tenant->settings ?? []), (array) ($data['settings'] ?? []));
        $timezone = $data['timezone'] ?? ($settings['timezone'] ?? null);

        if ($timezone !== null && trim((string) $timezone) !== '') {
            $settings['timezone'] = $this->normalizeTimezone((string) $timezone);
            unset($settings['database_timezone']);
        }

        if (array_key_exists('settings', $data) || array_key_exists('timezone', $data)) {
            $tenant->settings = $settings;
        }

        $tenant->save();

        return $this->companyDetail($tenant->fresh());
    }

    private function normalizeTimezone(?string $value): string
    {
        $timezone = trim((string) $value);

        if ($timezone === '') {
            return 'Asia/Kolkata';
        }

        if (! in_array($timezone, timezone_identifiers_list(), true)) {
            abort(422, 'Enter a valid timezone.');
        }

        return $timezone;
    }

    /**
     * Remove a sub-company of a tenant. Database connections, fiscal years,
     * module overrides and user access rows are removed by cascade.
     */
    public function deleteCompany(Company $company): void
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
    public function companyPayload(Company $company): array
    {
        return $this->companies->companyPayload($company);
    }

    /**
     * @return array<string, mixed>
     */
    public function findRootCompany(string $companyId): Company
    {
        $company = Company::query()->find($companyId);

        if (! $company) {
            abort(404, 'Company not found.');
        }

        return $company;
    }

    public function findSubCompany(Company $company, string $subCompanyId): Company
    {
        $subCompany = Company::query()
            ->where('tenant_id', $company->id)
            ->where('id', $subCompanyId)
            ->first();

        if (! $subCompany) {
            abort(404, 'Company not found.');
        }

        return $subCompany;
    }

    public function admins(): array
    {
        return PlatformUser::query()
            ->orderBy('name')
            ->get()
            ->map(fn (PlatformUser $admin) => $this->adminPayload($admin))
            ->values()
            ->all();
    }

    public function findByEmail(string $email): ?PlatformUser
    {
        return PlatformUser::query()->where('email', strtolower($email))->first();
    }

    public function findAdmin(string $id): ?PlatformUser
    {
        return PlatformUser::query()->find($id);
    }

    public function createAdmin(array $data): array
    {
        $admin = PlatformUser::query()->create([
            'name' => $data['name'],
            'email' => strtolower((string) $data['email']),
            'role' => $data['role'] ?? 'admin',
            'password' => $data['password'],
            'is_active' => (bool) ($data['isActive'] ?? true),
            'email_verified_at' => now(),
        ]);

        return $this->adminPayload($admin);
    }

    public function updateAdmin(string $id, array $data): array
    {
        $admin = PlatformUser::query()->findOrFail($id);

        if (array_key_exists('name', $data)) {
            $admin->name = $data['name'];
        }
        if (array_key_exists('email', $data)) {
            $admin->email = strtolower((string) $data['email']);
        }
        if (array_key_exists('role', $data)) {
            $admin->role = $data['role'];
        }
        if (array_key_exists('password', $data) && is_string($data['password']) && $data['password'] !== '') {
            $admin->password = $data['password'];
        }
        if (array_key_exists('isActive', $data)) {
            $admin->is_active = (bool) $data['isActive'];
        }

        $admin->save();

        return $this->adminPayload($admin->fresh());
    }

    public function deleteAdmin(string $id): void
    {
        PlatformUser::query()->findOrFail($id)->delete();
    }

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
            'tenantDatabase' => $tenant->database_name,
            'schemaName' => $tenant->schema_name,
            'timezone' => $tenant->resolvedTimezone(),
            'plan' => $tenant->plan,
            'status' => $tenant->status,
            'fiscalYear' => $tenant->fiscal_year,
            'settings' => array_merge((array) ($tenant->settings ?? []), ['timezone' => $tenant->resolvedTimezone()]),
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
