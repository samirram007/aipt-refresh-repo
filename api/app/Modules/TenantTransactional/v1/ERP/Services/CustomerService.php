<?php

namespace App\Modules\TenantTransactional\v1\ERP\Services;

use App\Modules\CentralModule\v1\Platform\Services\CompanyService;
use App\Modules\TenantTransactional\v1\Integrations\Events\EventEnvelope;
use App\Modules\TenantTransactional\v1\Integrations\Events\OutboxRecorder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomerService
{
    public function __construct(
        private CompanyService $companies,
        private OutboxRecorder $outbox,
    ) {}

    public function list(string $tenantId, array $filters = []): array
    {
        $query = DB::connection('tenant')->table('erp_customers')->where('tenant_id', $tenantId);

        if (! empty($filters['company_id'])) {
            $query->where('company_id', $filters['company_id']);
        }
        if (! empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%'.$filters['search'].'%')
                    ->orWhere('email', 'like', '%'.$filters['search'].'%')
                    ->orWhere('code', 'like', '%'.$filters['search'].'%');
            });
        }

        return $query->orderBy('name')->get()->map(fn ($row) => (array) $row)->all();
    }

    public function find(string $tenantId, string $id): ?object
    {
        return DB::connection('tenant')->table('erp_customers')
            ->where('tenant_id', $tenantId)
            ->where('id', $id)
            ->first();
    }

    /**
     * Idempotent customer creation/identification for CRM integration.
     */
    public function createOrIdentify(string $tenantId, string $companyId, array $data, ?string $correlationId = null): object
    {
        $this->companies->assertAccessible($tenantId, $companyId);

        $db = DB::connection('tenant');

        return $db->transaction(function () use ($db, $tenantId, $companyId, $data, $correlationId) {
            $existing = null;

            if (! empty($data['crm_contact_id'])) {
                $existing = $db->table('erp_customers')
                    ->where('tenant_id', $tenantId)
                    ->where('company_id', $companyId)
                    ->where('crm_contact_id', $data['crm_contact_id'])
                    ->first();
            }

            if (! $existing && ! empty($data['code'])) {
                $existing = $db->table('erp_customers')
                    ->where('tenant_id', $tenantId)
                    ->where('company_id', $companyId)
                    ->where('code', $data['code'])
                    ->first();
            }

            if (! $existing && ! empty($data['email'])) {
                $existing = $db->table('erp_customers')
                    ->where('tenant_id', $tenantId)
                    ->where('company_id', $companyId)
                    ->where('email', $data['email'])
                    ->first();
            }

            if ($existing) {
                return $existing;
            }

            $id = (string) Str::uuid7();
            $code = $data['code'] ?? 'CUST-'.strtoupper(substr($id, 0, 8));

            $record = [
                'id' => $id,
                'tenant_id' => $tenantId,
                'company_id' => $companyId,
                'code' => $code,
                'name' => $data['name'],
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'tax_number' => $data['tax_number'] ?? null,
                'credit_limit' => $data['credit_limit'] ?? '0.00',
                'outstanding_balance' => '0.00',
                'status' => 'active',
                'crm_contact_id' => $data['crm_contact_id'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $db->table('erp_customers')->insert($record);

            $this->outbox->record(EventEnvelope::make(
                'customer.created', $tenantId, $companyId, 'customer', $id,
                ['customer_id' => $id, 'name' => $record['name'], 'code' => $code, 'status' => 'active'],
                $correlationId,
            ));

            return (object) $record;
        });
    }

    public function block(string $tenantId, string $id, ?string $reason = null): object
    {
        $db = DB::connection('tenant');

        return $db->transaction(function () use ($db, $tenantId, $id, $reason) {
            $customer = $db->table('erp_customers')->where('tenant_id', $tenantId)->where('id', $id)->first();

            if (! $customer) {
                abort(404, 'Customer not found.');
            }

            $db->table('erp_customers')->where('id', $id)->update(['status' => 'blocked', 'updated_at' => now()]);

            $this->outbox->record(EventEnvelope::make(
                'customer.blocked', $tenantId, $customer->company_id, 'customer', $id,
                ['customer_id' => $id, 'reason' => $reason],
            ));

            return (object) array_merge((array) $customer, ['status' => 'blocked']);
        });
    }
}
