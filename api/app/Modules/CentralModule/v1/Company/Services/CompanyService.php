<?php

namespace App\Modules\CentralModule\v1\Company\Services;

use App\Enums\ActiveInactive;
use App\Modules\BaseModules\v1\FiscalYear\Models\FiscalYear;
use App\Modules\BaseModules\v1\User\Models\User;
use App\Modules\CentralModule\v1\Company\Contracts\CompanyServiceInterface;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyModule;
use App\Modules\CentralModule\v1\Currency\Models\Currency;
use App\Modules\CentralModule\v1\Tenant\Models\Tenant;
use App\Services\TenantProvisioner;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Creates and updates companies that belong to a tenant tenant.
 */
class CompanyService implements CompanyServiceInterface
{
    public function __construct(private TenantProvisioner $provisioner, private CompanyDomainService $domains) {}

    public function getAllByTenantId(string $tenantId): Collection
    {
        return Company::withTrashed()
            ->where('tenant_id', $tenantId)
            ->orderBy('name')
            ->get();
    }

    public function resolveTenant(string $tenantId): ?Company
    {
        if ($tenantId === '') {
            return null;
        }

        $tenant = Company::query()->find($tenantId);

        if ($tenant) {
            return $tenant;
        }

        return Company::query()
            ->where('tenant_id', $tenantId)
            ->orderBy('created_at')
            ->first();
    }

    /**
     * Resolve a company that belongs to the tenant, or stop the request.
     */
    public function findForTenant(string $tenantId, string $companyId, bool $withTrashed = false): Company
    {
        $tenant = $this->resolveTenant($tenantId);
        $tenantIds = array_values(array_unique(array_filter([
            $tenantId,
            (string) ($tenant?->id ?? ''),
            (string) ($tenant?->tenant_id ?? ''),
        ])));

        $query = $withTrashed ? Company::withTrashed() : Company::query();

        $company = $query->whereIn('tenant_id', $tenantIds)->where('id', $companyId)->first();

        if (! $company) {
            abort(404, 'Company not found for this tenant.');
        }

        return $company;
    }

    public function findById(string $companyId, bool $withTrashed = false): ?Company
    {
        $query = $withTrashed ? Company::withTrashed() : Company::query();

        return $query->find($companyId);
    }

    public function currentDatabaseCompany(string $tenantId): Company
    {
        $tenant = $this->resolveTenant($tenantId);
        $tenantIds = array_values(array_unique(array_filter([
            $tenantId,
            (string) ($tenant?->id ?? ''),
            (string) ($tenant?->tenant_id ?? ''),
        ])));

        $company = Company::query()
            ->whereIn('tenant_id', $tenantIds)
            ->whereNotNull('database_name')
            ->orderByDesc('created_at')
            ->first();

        if (! $company) {
            abort(404, 'Company not found for the current session.');
        }

        return $company;
    }

    public function findOrCreateTenantForUser(object $user): ?Company
    {
        if (empty($user->domain)) {
            return null;
        }

        $name = (string) ($user->name ?? 'Tenant');

        return Company::query()->firstOrCreate(
            ['tenant_id' => $user->getKey()],
            [
                'name' => $name,
                'code' => strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $name), 0, 6)) ?: 'TENANT',
                'slug' => Str::slug($name) ?: 'tenant',
                'subdomain' => Str::slug($name) ?: 'tenant',
                'domain' => $user->domain,
                'status' => 'active',
            ],
        );
    }

    public function tenantDomainExists(string $domain): bool
    {
        return Tenant::query()->where('domain', $domain)->exists();
    }

    public function enabledModulesCount(array $companyIds): int
    {
        return CompanyModule::query()
            ->whereIn('company_id', $companyIds)
            ->where('is_enabled', true)
            ->distinct('module')
            ->count('module');
    }

    public function companyModuleOverrides(string $companyId)
    {
        return CompanyModule::query()
            ->where('company_id', $companyId)
            ->get()
            ->keyBy('module');
    }

    public function assertAccessible(string $tenantId, ?string $companyId): Company
    {
        if ($companyId === null || $companyId === '') {
            abort(422, 'Company is required.');
        }

        $company = Company::query()
            ->where('tenant_id', $tenantId)
            ->where('id', $companyId)
            ->where('status', 'active')
            ->first();

        if (! $company) {
            abort(403, 'Company is not accessible for this tenant.');
        }

        return $company;
    }

    /**
     * Payload for a tenant company.
     *
     * @return array<string, mixed>
     */
    public function companyPayload(Company $company): array
    {
        $domains = $this->domains->companyDomainsPayload($company);

        return [
            'id' => $company->id,
            'tenantId' => $company->tenant_id,
            'name' => $company->name,
            'code' => $company->code,
            'currency' => $this->currencyCode($company->currency_id),
            'isActive' => (string) $company->status !== 'inactive',
            'isDeleted' => method_exists($company, 'trashed') ? $company->trashed() : false,
            'deletedAt' => $company->deleted_at?->toISOString(),
            'subdomain' => $company->subdomain,
            'domain' => $company->domain ?: ($domains[0]['domain'] ?? $company->subdomain),
            'databaseName' => $company->database_name,
            'schemaName' => $company->schema_name,
            'timezone' => $company->resolvedTimezone(),
            'databaseTimezone' => $company->resolvedTimezone(),
            'suggestedDatabaseName' => $this->suggestDatabaseName($company),
            'domains' => $domains,
            'fiscalYears' => $this->fiscalYearsFor($company),
            'createdAt' => $company->created_at?->toISOString(),
            'updatedAt' => $company->updated_at?->toISOString(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(Company $tenant, array $data, ?User $actingUser = null): Company
    {
        $code = $this->normalizeCode((string) $data['code']);
        $subdomain = $this->resolveSubdomain($tenant, $data, $code);

        $requestedDomain = isset($data['domain']) && trim((string) $data['domain']) !== ''
            ? (string) $data['domain']
            : $this->domains->defaultCompanyDomain($tenant, $subdomain);
        $companyDomain = $this->domains->validateCompanyDomain($tenant, $requestedDomain);

        $tenantOwnerId = (string) $tenant->id;

        if (
            Company::query()
                ->where('tenant_id', $tenantOwnerId)
                ->where('code', $code)
                ->exists()
        ) {
            abort(422, 'The company code has already been taken.');
        }

        $slug = $this->resolveSlug((string) $data['name']);
        $name = $this->resolveName((string) $data['name'], $tenantOwnerId);
        $timezone = $this->resolveTimezone($data['timezone'] ?? null, $tenant->resolvedTimezone());

        $company = Company::query()->create([
            'tenant_id' => $tenantOwnerId,
            'name' => $name,
            'code' => $code,
            'slug' => $slug,
            'schema_name' => 'public',
            'subdomain' => $subdomain,
            'domain' => $companyDomain,
            'currency_id' => $this->currencyId($data['currency'] ?? 'USD'),
            'settings' => ['timezone' => $timezone],
            'status' => ($data['isActive'] ?? true) ? 'active' : 'inactive',
        ]);

        try {
            $this->provisioner->provisionCompany(
                $tenant,
                $company,
                isset($data['fiscalYear']) ? (int) $data['fiscalYear'] : null,
                $data['startDate'] ?? null,
                $data['endDate'] ?? null,
                $this->resolveOwner($tenant, $actingUser),
                $timezone,
            );

        } catch (\Throwable $exception) {
            $company->forceDelete();

            throw $exception;
        }

        return $company->fresh();
    }

    public function startDatabase(Company $tenant, Company $company, array $data, ?User $actingUser = null): Company
    {
        if ($company->database_name) {
            abort(422, 'This company already has a database.');
        }

        $database = strtolower(trim((string) ($data['databaseName'] ?? '')));

        if ($database === '') {
            $database = $this->provisioner->companyDatabaseNameFor($tenant, $company);
        }

        if (! preg_match('/^[a-z0-9][a-z0-9_]{0,62}$/', $database)) {
            abort(422, 'The database name may only contain lowercase letters, numbers and underscores.');
        }

        if (
            Company::withTrashed()
                ->whereRaw('LOWER(database_name) = ?', [$database])
                ->where('id', '!=', $company->id)
                ->exists()
        ) {
            abort(422, 'The database name has already been taken.');
        }

        $year = isset($data['fiscalYear']) ? (int) $data['fiscalYear'] : (int) date('Y');
        $startDate = $data['startDate'] ?? sprintf('%04d-01-01', $year);
        $endDate = $data['endDate'] ?? sprintf('%04d-12-31', $year);
        $timezone = $this->resolveTimezone($data['timezone'] ?? null, $company->resolvedTimezone());
        $createFiscalYear = array_key_exists('createFiscalYear', $data)
            ? filter_var($data['createFiscalYear'], FILTER_VALIDATE_BOOLEAN)
            : true;

        $company->forceFill(['settings' => $this->withTimezoneSetting($company, $timezone)])->save();

        $this->provisioner->provisionCompany(
            $tenant,
            $company,
            $year,
            $startDate,
            $endDate,
            $this->resolveOwner($tenant, $actingUser),
            $timezone,
            $database,
            $createFiscalYear,
            isset($data['fiscalYearName']) ? (string) $data['fiscalYearName'] : null,
        );

        return $company->fresh();
    }

    public function updateDatabase(Company $company, array $data): Company
    {
        if (! $company->database_name) {
            abort(422, 'This company does not have a database.');
        }

        $current = (string) $company->database_name;
        $database = strtolower(trim((string) ($data['databaseName'] ?? $current)));

        if (! preg_match('/^[a-z0-9][a-z0-9_]{0,62}$/', $database)) {
            abort(422, 'The database name may only contain lowercase letters, numbers and underscores.');
        }

        if ($database !== $current) {
            if (
                Company::withTrashed()
                    ->whereRaw('LOWER(database_name) = ?', [$database])
                    ->where('id', '!=', $company->id)
                    ->exists()
            ) {
                abort(422, 'The database name has already been taken.');
            }

            $this->provisioner->renameCompanyDatabase($current, $database);
            $company->database_name = $database;
        }

        if (array_key_exists('timezone', $data) && trim((string) $data['timezone']) !== '') {
            $company->settings = $this->withTimezoneSetting($company, $this->resolveTimezone($data['timezone'], $company->resolvedTimezone()));
        }

        $company->save();

        return $company->fresh();
    }

    public function createFiscalYear(Company $tenant, Company $company, array $data): array
    {
        if (! $company->database_name) {
            abort(422, 'Start the company database first.');
        }

        $startDate = (string) ($data['start_date'] ?? '');
        $endDate = (string) ($data['end_date'] ?? '');
        $year = isset($data['year'])
            ? (int) $data['year']
            : ($startDate !== '' ? (int) date('Y', strtotime($startDate)) : (int) date('Y'));
        $startDate = $startDate !== '' ? $startDate : sprintf('%04d-04-01', $year);
        $endDate = $endDate !== '' ? $endDate : sprintf('%04d-03-31', $year + 1);
        $name = trim((string) ($data['name'] ?? '')) ?: 'FY '.$year;
        $status = ($data['status'] ?? 'open') === 'closed' ? 'closed' : 'open';
        $isActive = array_key_exists('isActive', $data) ? (bool) $data['isActive'] : true;

        $exists = $this->provisioner->withCompanyDatabase($company, function () use ($company, $name) {
            return Schema::connection('company')->hasTable('fiscal_years')
                && DB::connection('company')->table('fiscal_years')
                    ->where('company_id', $company->id)
                    ->where('name', $name)
                    ->exists();
        });

        if ($exists) {
            abort(422, 'This fiscal year already exists for the company.');
        }

        $record = $this->provisioner->provisionFiscalYear(
            $tenant,
            $company,
            $year,
            $status,
            $isActive,
            $startDate,
            $endDate,
            $name,
        );

        return $this->fiscalYearPayload($record);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function fiscalYearsFor(Company $company): array
    {
        if (! $company->database_name) {
            return [];
        }

        try {
            return $this->provisioner->withCompanyDatabase($company, function () use ($company) {
                if (! Schema::connection('company')->hasTable('fiscal_years')) {
                    return [];
                }

                return DB::connection('company')->table('fiscal_years')
                    ->where('company_id', $company->id)
                    ->orderBy('start_date')
                    ->get()
                    ->map(fn ($fiscalYear) => $this->fiscalYearPayload($fiscalYear))
                    ->values()
                    ->all();
            });
        } catch (\Throwable) {
            return [];
        }
    }

    public function updateFiscalYear(Company $company, string $fiscalYearId, array $data): FiscalYear
    {
        return $this->provisioner->withCompanyDatabase($company, function () use ($company, $fiscalYearId, $data) {
            $fiscalYear = FiscalYear::query()
                ->where('company_id', $company->id)
                ->findOrFail($fiscalYearId);

            if (array_key_exists('status', $data)) {
                $fiscalYear->status = ($data['status'] === 'closed')
                    ? ActiveInactive::Inactive
                    : ActiveInactive::Active;
            }

            if (array_key_exists('isActive', $data)) {
                $fiscalYear->status = $data['isActive']
                    ? ActiveInactive::Active
                    : ActiveInactive::Inactive;

                if ($data['isActive']) {
                    DB::connection('company')->table('fiscal_years')
                        ->where('company_id', $company->id)
                        ->where('id', '!=', $fiscalYear->id)
                        ->update(['status' => ActiveInactive::Inactive->value, 'updated_at' => now()]);
                }
            }

            $fiscalYear->save();

            return $fiscalYear->fresh();
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function fiscalYearPayload(object $fiscalYear): array
    {
        $rawStatus = $fiscalYear->status ?? null;
        $status = $rawStatus instanceof ActiveInactive
            ? $rawStatus->value
            : (is_object($rawStatus) && property_exists($rawStatus, 'value') ? (string) $rawStatus->value : (string) $rawStatus);
        $isActive = $status === ActiveInactive::Active->value;
        $startDate = $fiscalYear->start_date ?? null;
        $endDate = $fiscalYear->end_date ?? null;

        return [
            'id' => (string) $fiscalYear->id,
            'name' => (string) $fiscalYear->name,
            'schemaName' => (string) ($fiscalYear->schema_name ?: 'public'),
            'startDate' => $startDate ? date('Y-m-d', strtotime((string) $startDate)) : null,
            'endDate' => $endDate ? date('Y-m-d', strtotime((string) $endDate)) : null,
            'status' => $isActive ? 'open' : 'closed',
            'isActive' => $isActive,
        ];
    }

    public function deleteCompany(Company $company): void
    {
        if ($company->database_name) {
            $this->removeDatabase($company);
            $company->refresh();
        }

        $company->delete();
    }

    public function removeDatabase(Company $company): Company
    {
        if (! $company->database_name) {
            abort(422, 'This company does not have a database.');
        }

        $this->provisioner->removeCompanyDatabase($company);

        $company->forceFill([
            'database_name' => null,
            'schema_name' => 'public',
        ])->save();

        return $company->fresh();
    }

    private function suggestDatabaseName(Company $company): string
    {
        $tenantId = (string) ($company->tenant_id ?: $company->id);
        $tenant = $this->resolveTenant($tenantId) ?? $company;

        return $this->provisioner->companyDatabaseNameFor($tenant, $company);
    }

    private function resolveSubdomain(Company $tenant, array $data, string $code): string
    {
        $requested = strtolower(trim((string) ($data['subdomain'] ?? '')));

        if ($requested !== '') {
            if (Company::query()->where('subdomain', $requested)->exists()) {
                abort(422, 'The company subdomain has already been taken.');
            }

            return $requested;
        }

        $base = Str::slug($code) !== '' ? Str::slug($code) : Str::lower($code);
        $subdomain = $base;
        $suffix = 2;

        while (Company::query()->where('subdomain', $subdomain)->exists()) {
            $subdomain = $base.'-'.$suffix;
            $suffix++;
        }

        return $subdomain;
    }

    private function resolveSlug(string $name): string
    {
        $base = Str::slug($name) !== '' ? Str::slug($name) : Str::lower($name);
        $slug = $base;
        $suffix = 2;

        while (Company::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    private function resolveName(string $name, string $tenantOwnerId): string
    {
        $base = $name;
        $candidate = $base;
        $suffix = 2;

        while (
            Company::withTrashed()
                ->where('tenant_id', $tenantOwnerId)
                ->where('name', $candidate)
                ->exists()
        ) {
            $candidate = $base.' '.$suffix;
            $suffix++;
        }

        return $candidate;
    }

    private function resolveOwner(Company $tenant, ?User $actingUser): User
    {
        if ($actingUser !== null) {
            return $actingUser;
        }

        if ($tenant->tenant_id !== null) {
            $owner = User::query()->find($tenant->tenant_id);

            if ($owner !== null) {
                return $owner;
            }
        }

        if ($tenant->owner_email !== null) {
            $owner = User::query()->where('email', $tenant->owner_email)->first();

            if ($owner !== null) {
                return $owner;
            }
        }

        return User::query()->where('domain', $tenant->subdomain)->firstOrFail();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Company $company, array $data, ?Company $tenant = null): Company
    {
        $tenantOwnerId = (string) ($company->tenant_id ?: $company->id);

        if (array_key_exists('name', $data)) {
            $name = trim((string) $data['name']);

            if ($name === '') {
                abort(422, 'The company name field is required.');
            }

            if (
                Company::withTrashed()
                    ->where('tenant_id', $tenantOwnerId)
                    ->where('name', $name)
                    ->where('id', '!=', $company->id)
                    ->exists()
            ) {
                abort(422, 'The company name has already been taken.');
            }

            $company->name = $name;
        }

        if (array_key_exists('code', $data)) {
            $code = $this->normalizeCode((string) $data['code']);

            if ($code === '') {
                abort(422, 'The company code field is required.');
            }

            if (
                Company::withTrashed()
                    ->where('tenant_id', $tenantOwnerId)
                    ->where('code', $code)
                    ->where('id', '!=', $company->id)
                    ->exists()
            ) {
                abort(422, 'The company code has already been taken.');
            }

            $company->code = $code;
        }

        if (array_key_exists('currency', $data)) {
            $company->currency_id = $this->currencyId($data['currency']);
        }

        if (array_key_exists('isActive', $data)) {
            $company->status = $data['isActive'] ? 'active' : 'inactive';
        }

        if (array_key_exists('timezone', $data)) {
            $company->settings = $this->withTimezoneSetting($company, $this->resolveTimezone($data['timezone'], $company->resolvedTimezone()));
        }

        if (array_key_exists('subdomain', $data)) {
            $subdomain = strtolower(trim((string) ($data['subdomain'] ?? '')));

            if ($subdomain === '') {
                $company->subdomain = null;
            } else {
                if (
                    Company::query()
                        ->where('subdomain', $subdomain)
                        ->where('id', '!=', $company->id)
                        ->exists()
                ) {
                    abort(422, 'The company subdomain has already been taken.');
                }

                $company->subdomain = $subdomain;
            }
        }

        if (array_key_exists('domain', $data) && $tenant !== null) {
            $domain = trim((string) ($data['domain'] ?? ''));

            if ($domain === '') {
                $company->domain = null;
            } else {
                $company->domain = $this->domains->validateCompanyDomain($tenant, $domain, $company->id);
            }
        }

        $company->save();

        return $company->fresh();
    }

    public function normalizeCode(string $code): string
    {
        return Str::upper(trim($code));
    }

    private function resolveTimezone(?string $value, ?string $fallback = null): string
    {
        $timezone = trim((string) $value);

        if ($timezone === '') {
            $timezone = trim((string) $fallback);
        }

        if ($timezone === '') {
            $timezone = 'Asia/Kolkata';
        }

        if (! in_array($timezone, timezone_identifiers_list(), true)) {
            abort(422, 'Enter a valid timezone.');
        }

        return $timezone;
    }

    /**
     * @return array<string, mixed>
     */
    private function withTimezoneSetting(Company $company, string $timezone): array
    {
        $settings = (array) ($company->settings ?? []);
        $settings['timezone'] = $timezone;
        unset($settings['database_timezone']);

        return $settings;
    }

    private function currencyId(?string $code): ?string
    {
        $code = Str::upper(trim((string) ($code ?: 'USD')));

        return Currency::query()->where('code', $code)->value('id');
    }

    private function currencyCode(?string $currencyId): ?string
    {
        if ($currencyId === null) {
            return null;
        }

        return Currency::query()->where('id', $currencyId)->value('code') ?? $currencyId;
    }
}
