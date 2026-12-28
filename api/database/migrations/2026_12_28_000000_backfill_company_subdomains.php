<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    protected $connection = 'central';

    public function up(): void
    {
        $central = DB::connection('central');

        $companies = $central->table('platform_companies')
            ->whereNotIn('id', $central->table('tenant_domains')
                ->whereNotNull('company_id')
                ->select('company_id'))
            ->get();

        foreach ($companies as $company) {
            $tenant = $central->table('companies')->where('id', $company->company_id)->first();

            if (! $tenant) {
                continue;
            }

            $primary = $central->table('tenant_domains')
                ->where('tenant_id', $tenant->id)
                ->where('is_primary', true)
                ->first();

            $baseDomain = $primary?->domain
                ?: $tenant->subdomain.'.'.config('platform.domain', 'localhost');
            $domain = strtolower($company->code).'.'.ltrim(strtolower($baseDomain), '.');

            if ($central->table('tenant_domains')->where('domain', $domain)->exists()) {
                continue;
            }

            $central->table('tenant_domains')->insert([
                'id' => (string) Str::uuid7(),
                'tenant_id' => $tenant->id,
                'company_id' => $company->id,
                'domain' => $domain,
                'is_primary' => false,
                'status' => 'active',
                'verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Company subdomains are data, not schema. Keep them on rollback.
    }
};
