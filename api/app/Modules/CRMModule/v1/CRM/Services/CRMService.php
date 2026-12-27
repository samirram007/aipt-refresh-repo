<?php

namespace App\Modules\CRMModule\v1\CRM\Services;

use App\Modules\TenantTransactional\v1\Integrations\Contracts\CustomerIntegrationInterface;
use App\Modules\TenantTransactional\v1\Integrations\Contracts\SalesOrderIntegrationInterface;
use App\Modules\TenantTransactional\v1\Integrations\Events\OutboxRecorder;
use App\Support\Money;
use App\Support\TenantContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class CRMService
{
    public function __construct(
        private CustomerIntegrationInterface $customers,
        private SalesOrderIntegrationInterface $salesOrders,
        private OutboxRecorder $outbox,
    ) {}

    protected function db()
    {
        return DB::connection('tenant');
    }

    protected function uuid(): string
    {
        return (string) Str::uuid7();
    }

    protected function notFound(string $what): never
    {
        abort(404, "{$what} not found.");
    }

    protected function timeline(TenantContext $ctx, array $data): void
    {
        $this->db()->table('crm_timeline_entries')->insert([
            'id' => $this->uuid(),
            'tenant_id' => $ctx->tenantId,
            'company_id' => $data['company_id'] ?? null,
            'erp_customer_id' => $data['erp_customer_id'] ?? null,
            'lead_id' => $data['lead_id'] ?? null,
            'contact_id' => $data['contact_id'] ?? null,
            'type' => $data['type'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'occurred_at' => $data['occurred_at'] ?? now(),
            'source' => 'crm',
            'reference_type' => $data['reference_type'] ?? null,
            'reference_id' => $data['reference_id'] ?? null,
            'metadata' => isset($data['metadata']) ? json_encode($data['metadata']) : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // ---------- Leads ----------

    public function getLeads(TenantContext $ctx, array $filters = []): array
    {
        $q = $this->db()->table('crm_leads')->where('tenant_id', $ctx->tenantId);
        if (! empty($filters['status'])) {
            $q->where('status', $filters['status']);
        }
        if (! empty($filters['search'])) {
            $s = $filters['search'];
            $q->where(function ($w) use ($s) {
                $w->where('first_name', 'like', "%{$s}%")->orWhere('last_name', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%")->orWhere('company', 'like', "%{$s}%");
            });
        }

        return $q->orderByDesc('created_at')->get()->map(fn ($r) => (array) $r)->all();
    }

    public function findLead(TenantContext $ctx, string $id): object
    {
        $lead = $this->db()->table('crm_leads')->where('tenant_id', $ctx->tenantId)->where('id', $id)->first();
        if (! $lead) {
            $this->notFound('Lead');
        }

        return $lead;
    }

    public function detectLeadDuplicate(TenantContext $ctx, ?string $email, ?string $phone): ?object
    {
        if (! $email && ! $phone) {
            return null;
        }

        return $this->db()->table('crm_leads')->where('tenant_id', $ctx->tenantId)
            ->where(function ($q) use ($email, $phone) {
                if ($email) {
                    $q->orWhere('email', $email);
                }
                if ($phone) {
                    $q->orWhere('phone', $phone);
                }
            })->first();
    }

    public function createLead(TenantContext $ctx, array $data, string $userId): array
    {
        $duplicate = $this->detectLeadDuplicate($ctx, $data['email'] ?? null, $data['phone'] ?? null);
        if ($duplicate) {
            return ['lead' => (array) $duplicate, 'duplicate_detected' => true];
        }

        $id = $this->uuid();
        $record = [
            'id' => $id,
            'tenant_id' => $ctx->tenantId,
            'company_id' => $data['company_id'] ?? null,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'company' => $data['company'],
            'source' => $data['source'] ?? null,
            'status' => $data['status'] ?? 'new',
            'score' => (int) ($data['score'] ?? 0),
            'value' => Money::normalize($data['value'] ?? 0),
            'notes' => $data['notes'] ?? null,
            'assigned_to' => $data['assigned_to'] ?? null,
            'created_by' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ];
        $this->db()->table('crm_leads')->insert($record);
        $this->timeline($ctx, ['lead_id' => $id, 'company_id' => $record['company_id'], 'type' => 'lead', 'title' => 'Lead created', 'description' => $record['company'], 'reference_type' => 'lead', 'reference_id' => $id]);

        return ['lead' => $record, 'duplicate_detected' => false];
    }

    public function updateLead(TenantContext $ctx, string $id, array $data): array
    {
        $this->findLead($ctx, $id);
        $allowed = ['first_name', 'last_name', 'email', 'phone', 'company', 'source', 'status', 'score', 'value', 'notes', 'assigned_to', 'company_id'];
        $updates = array_intersect_key($data, array_flip($allowed));
        if (isset($updates['value'])) {
            $updates['value'] = Money::normalize($updates['value']);
        }
        $updates['updated_at'] = now();
        $this->db()->table('crm_leads')->where('tenant_id', $ctx->tenantId)->where('id', $id)->update($updates);

        return (array) $this->findLead($ctx, $id);
    }

    public function qualifyLead(TenantContext $ctx, string $id, array $data = []): array
    {
        $lead = $this->findLead($ctx, $id);
        if (in_array($lead->status, ['converted', 'lost', 'unqualified'], true)) {
            throw ValidationException::withMessages(['status' => ['Lead cannot be qualified from its current status.']]);
        }

        $score = $data['score'] ?? $lead->score;
        $this->db()->table('crm_leads')->where('id', $id)->update([
            'status' => 'qualified',
            'score' => (int) $score,
            'notes' => $data['notes'] ?? $lead->notes,
            'updated_at' => now(),
        ]);
        $this->timeline($ctx, ['lead_id' => $id, 'company_id' => $lead->company_id, 'type' => 'lead', 'title' => 'Lead qualified', 'reference_type' => 'lead', 'reference_id' => $id]);

        return (array) $this->findLead($ctx, $id);
    }

    public function convertLead(TenantContext $ctx, string $id, array $data, string $userId): array
    {
        $lead = $this->findLead($ctx, $id);
        $companyId = $data['company_id'] ?? null;
        $idempotencyKey = $data['idempotency_key'] ?? null;

        // Retry-safe: completed conversions return the existing ERP customer.
        if ($lead->conversion_status === 'completed' && $lead->erp_customer_id) {
            return [
                'lead' => (array) $lead,
                'conversion_status' => 'completed',
                'erp_customer_id' => $lead->erp_customer_id,
                'idempotent_replay' => true,
            ];
        }

        $existingConversion = $this->db()->table('crm_lead_conversions')
            ->where('tenant_id', $ctx->tenantId)->where('lead_id', $id)
            ->when($idempotencyKey, fn ($q) => $q->where('idempotency_key', $idempotencyKey))
            ->orderByDesc('created_at')->first();

        if ($existingConversion && $existingConversion->status === 'completed' && $existingConversion->erp_customer_id) {
            return [
                'lead' => (array) $lead,
                'conversion_status' => 'completed',
                'erp_customer_id' => $existingConversion->erp_customer_id,
                'idempotent_replay' => true,
            ];
        }

        if (! $companyId) {
            throw ValidationException::withMessages(['company_id' => ['A target ERP company is required.']]);
        }
        if ($lead->status !== 'qualified') {
            throw ValidationException::withMessages(['status' => ['Only a qualified lead can be converted.']]);
        }
        if (! $lead->email && ! $lead->phone) {
            throw ValidationException::withMessages(['lead' => ['Lead requires an email or phone before conversion.']]);
        }

        $conversionId = $existingConversion->id ?? $this->uuid();
        if (! $existingConversion) {
            $this->db()->table('crm_lead_conversions')->insert([
                'id' => $conversionId,
                'tenant_id' => $ctx->tenantId,
                'lead_id' => $id,
                'company_id' => $companyId,
                'status' => 'pending',
                'idempotency_key' => $idempotencyKey ?: null,
                'attempts' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->db()->table('crm_lead_conversions')->where('id', $conversionId)->update(['status' => 'processing', 'attempts' => DB::raw('attempts + 1'), 'updated_at' => now()]);
        $this->db()->table('crm_leads')->where('id', $id)->update(['conversion_status' => 'processing', 'updated_at' => now()]);

        try {
            $customer = $this->customers->ensureCustomer($ctx->tenantId, $companyId, [
                'name' => $lead->company ?: trim($lead->first_name.' '.$lead->last_name),
                'email' => $lead->email,
                'phone' => $lead->phone,
                'code' => $data['customer_code'] ?? null,
                'crm_contact_id' => $id,
            ], $idempotencyKey, $data['correlation_id'] ?? null);

            $this->db()->transaction(function () use ($ctx, $id, $companyId, $conversionId, $customer) {
                $this->db()->table('crm_leads')->where('id', $id)->update([
                    'status' => 'converted',
                    'conversion_status' => 'completed',
                    'erp_customer_id' => $customer['id'],
                    'company_id' => $companyId,
                    'converted_at' => now(),
                    'updated_at' => now(),
                ]);

                $this->db()->table('crm_lead_conversions')->where('id', $conversionId)->update([
                    'status' => 'completed',
                    'erp_customer_id' => $customer['id'],
                    'error' => null,
                    'updated_at' => now(),
                ]);

                $this->db()->table('crm_customer_links')->insert([
                    'id' => $this->uuid(),
                    'tenant_id' => $ctx->tenantId,
                    'company_id' => $companyId,
                    'erp_customer_id' => $customer['id'],
                    'lead_id' => $id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $this->timeline($ctx, [
                    'lead_id' => $id,
                    'company_id' => $companyId,
                    'erp_customer_id' => $customer['id'],
                    'type' => 'conversion',
                    'title' => 'Lead converted to customer',
                    'description' => $customer['name'],
                    'reference_type' => 'erp_customer',
                    'reference_id' => $customer['id'],
                ]);
            });

            return [
                'lead' => (array) $this->findLead($ctx, $id),
                'conversion_status' => 'completed',
                'erp_customer_id' => $customer['id'],
                'customer' => $customer,
            ];
        } catch (\Throwable $e) {
            $status = $e instanceof HttpExceptionInterface ? 'requires_review' : 'failed';
            $this->db()->table('crm_lead_conversions')->where('id', $conversionId)->update([
                'status' => $status, 'error' => $e->getMessage(), 'updated_at' => now(),
            ]);
            $this->db()->table('crm_leads')->where('id', $id)->update(['conversion_status' => $status, 'updated_at' => now()]);

            throw $e;
        }
    }

    // ---------- Contacts ----------

    public function getContacts(TenantContext $ctx, array $filters = []): array
    {
        $q = $this->db()->table('crm_contacts')->where('tenant_id', $ctx->tenantId);
        if (! empty($filters['type'])) {
            $q->where('type', $filters['type']);
        }
        if (! empty($filters['search'])) {
            $s = $filters['search'];
            $q->where(function ($w) use ($s) {
                $w->where('first_name', 'like', "%{$s}%")->orWhere('last_name', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%")->orWhere('company', 'like', "%{$s}%");
            });
        }

        return $q->orderBy('last_name')->get()->map(fn ($r) => (array) $r)->all();
    }

    public function findContact(TenantContext $ctx, string $id): object
    {
        $row = $this->db()->table('crm_contacts')->where('tenant_id', $ctx->tenantId)->where('id', $id)->first();
        if (! $row) {
            $this->notFound('Contact');
        }

        return $row;
    }

    public function createContact(TenantContext $ctx, array $data): array
    {
        $id = $this->uuid();
        $record = array_merge([
            'id' => $id,
            'tenant_id' => $ctx->tenantId,
            'type' => 'customer',
            'created_at' => now(),
            'updated_at' => now(),
        ], array_intersect_key($data, array_flip([
            'company_id', 'crm_company_id', 'first_name', 'last_name', 'email', 'phone', 'company',
            'designation', 'type', 'address', 'city', 'state', 'zip_code', 'country', 'notes', 'preferences',
        ])));
        $record['preferences'] = isset($record['preferences']) ? json_encode($record['preferences']) : null;
        $this->db()->table('crm_contacts')->insert($record);
        $this->timeline($ctx, ['contact_id' => $id, 'company_id' => $record['company_id'] ?? null, 'type' => 'contact', 'title' => 'Contact created', 'reference_type' => 'contact', 'reference_id' => $id]);

        return (array) $this->findContact($ctx, $id);
    }

    public function updateContact(TenantContext $ctx, string $id, array $data): array
    {
        $this->findContact($ctx, $id);
        $updates = array_intersect_key($data, array_flip([
            'company_id', 'crm_company_id', 'first_name', 'last_name', 'email', 'phone', 'company',
            'designation', 'type', 'address', 'city', 'state', 'zip_code', 'country', 'notes', 'preferences',
        ]));
        if (isset($updates['preferences'])) {
            $updates['preferences'] = json_encode($updates['preferences']);
        }
        $updates['updated_at'] = now();
        $this->db()->table('crm_contacts')->where('tenant_id', $ctx->tenantId)->where('id', $id)->update($updates);

        return (array) $this->findContact($ctx, $id);
    }

    public function deleteContact(TenantContext $ctx, string $id): bool
    {
        $this->findContact($ctx, $id);

        return (bool) $this->db()->table('crm_contacts')->where('tenant_id', $ctx->tenantId)->where('id', $id)->delete();
    }

    // ---------- Opportunities ----------

    public function getOpportunities(TenantContext $ctx, array $filters = []): array
    {
        $q = $this->db()->table('crm_opportunities')->where('tenant_id', $ctx->tenantId);
        if (! empty($filters['status'])) {
            $q->where('status', $filters['status']);
        }
        if (! empty($filters['stage'])) {
            $q->where('stage', $filters['stage']);
        }

        return $q->orderByDesc('created_at')->get()->map(fn ($r) => (array) $r)->all();
    }

    public function findOpportunity(TenantContext $ctx, string $id): object
    {
        $row = $this->db()->table('crm_opportunities')->where('tenant_id', $ctx->tenantId)->where('id', $id)->first();
        if (! $row) {
            $this->notFound('Opportunity');
        }

        return $row;
    }

    public function createOpportunity(TenantContext $ctx, array $data, string $userId): array
    {
        $id = $this->uuid();
        $probability = (int) ($data['probability'] ?? 0);
        $record = [
            'id' => $id,
            'tenant_id' => $ctx->tenantId,
            'company_id' => $data['company_id'] ?? null,
            'name' => $data['name'],
            'lead_id' => $data['lead_id'] ?? null,
            'contact_id' => $data['contact_id'] ?? null,
            'crm_company_id' => $data['crm_company_id'] ?? null,
            'erp_customer_id' => $data['erp_customer_id'] ?? null,
            'value' => Money::normalize($data['value'] ?? 0),
            'expected_close_date' => $data['expected_close_date'] ?? null,
            'sales_rep_id' => $data['sales_rep_id'] ?? $userId,
            'stage' => $data['stage'] ?? 'qualification',
            'probability' => $probability,
            'products' => isset($data['products']) ? json_encode($data['products']) : null,
            'competitors' => isset($data['competitors']) ? json_encode($data['competitors']) : null,
            'loss_reason' => $data['loss_reason'] ?? null,
            'status' => $data['status'] ?? 'open',
            'created_at' => now(),
            'updated_at' => now(),
        ];
        $this->db()->table('crm_opportunities')->insert($record);
        $this->timeline($ctx, [
            'lead_id' => $record['lead_id'], 'contact_id' => $record['contact_id'],
            'erp_customer_id' => $record['erp_customer_id'], 'company_id' => $record['company_id'],
            'type' => 'opportunity', 'title' => 'Opportunity created', 'description' => $record['name'],
            'reference_type' => 'opportunity', 'reference_id' => $id,
        ]);

        return (array) $this->findOpportunity($ctx, $id);
    }

    public function updateOpportunity(TenantContext $ctx, string $id, array $data): array
    {
        $this->findOpportunity($ctx, $id);
        $updates = array_intersect_key($data, array_flip([
            'company_id', 'name', 'lead_id', 'contact_id', 'crm_company_id', 'erp_customer_id', 'value',
            'expected_close_date', 'sales_rep_id', 'stage', 'probability', 'products', 'competitors', 'loss_reason', 'status',
        ]));
        if (isset($updates['value'])) {
            $updates['value'] = Money::normalize($updates['value']);
        }
        foreach (['products', 'competitors'] as $json) {
            if (isset($updates[$json])) {
                $updates[$json] = json_encode($updates[$json]);
            }
        }
        $updates['updated_at'] = now();
        $this->db()->table('crm_opportunities')->where('tenant_id', $ctx->tenantId)->where('id', $id)->update($updates);

        return (array) $this->findOpportunity($ctx, $id);
    }

    public function deleteOpportunity(TenantContext $ctx, string $id): bool
    {
        $this->findOpportunity($ctx, $id);

        return (bool) $this->db()->table('crm_opportunities')->where('tenant_id', $ctx->tenantId)->where('id', $id)->delete();
    }

    public function submitOpportunityOrder(TenantContext $ctx, string $id, array $data, string $userId): array
    {
        $opp = $this->findOpportunity($ctx, $id);
        $companyId = $data['company_id'] ?? $opp->company_id;
        if (! $companyId) {
            throw ValidationException::withMessages(['company_id' => ['A target ERP company is required.']]);
        }

        $quotation = null;
        if (! empty($data['quotation_id'])) {
            $quotation = $this->db()->table('crm_quotations')
                ->where('tenant_id', $ctx->tenantId)->where('id', $data['quotation_id'])->where('opportunity_id', $id)->first();
            if (! $quotation) {
                throw ValidationException::withMessages(['quotation_id' => ['Quotation not found for this opportunity.']]);
            }
            if ($quotation->status !== 'accepted') {
                throw ValidationException::withMessages(['quotation_id' => ['Quotation must be accepted before submitting a sales order.']]);
            }
        } elseif ($opp->erp_sales_order_id) {
            return ['opportunity' => (array) $opp, 'sales_order' => $this->salesOrders->find($ctx->tenantId, $opp->erp_sales_order_id), 'idempotent_replay' => true];
        }

        $customerId = $data['customer_id'] ?? $quotation?->erp_customer_id ?? $opp->erp_customer_id;
        if (! $customerId) {
            throw ValidationException::withMessages(['customer_id' => ['An ERP customer is required before submitting a sales order.']]);
        }

        $items = $data['items'] ?? [];
        if (! $items && $quotation) {
            $items = $this->db()->table('crm_quotation_items')->where('quotation_id', $quotation->id)->get()->map(fn ($i) => [
                'product_id' => $i->product_id,
                'description' => $i->description,
                'quantity' => $i->quantity,
                'unit_price' => $i->unit_price,
                'discount_percent' => $i->discount_percent,
                'tax_rate' => $i->tax_rate,
            ])->all();
        }

        $order = $this->salesOrders->submit($ctx->tenantId, $companyId, [
            'customer_id' => $customerId,
            'fiscal_year_id' => $data['fiscal_year_id'] ?? $ctx->fiscalYearId,
            'items' => $items,
            'crm_opportunity_id' => $id,
            'crm_quotation_id' => $quotation?->id,
            'notes' => $data['notes'] ?? null,
        ], $data['idempotency_key'] ?? null, $userId);

        $this->db()->transaction(function () use ($ctx, $id, $order, $companyId, $quotation) {
            $this->db()->table('crm_opportunities')->where('id', $id)->update([
                'company_id' => $companyId,
                'erp_customer_id' => $order['customer_id'],
                'erp_sales_order_id' => $order['id'],
                'erp_sales_order_status' => $order['status'],
                'status' => $order['status'] === 'confirmed' ? 'won' : 'open',
                'submitted_at' => now(),
                'updated_at' => now(),
            ]);
            if ($quotation) {
                $this->db()->table('crm_quotations')->where('id', $quotation->id)->update([
                    'erp_sales_order_id' => $order['id'], 'status' => 'converted', 'updated_at' => now(),
                ]);
            }
            $this->timeline($ctx, [
                'erp_customer_id' => $order['customer_id'], 'company_id' => $companyId,
                'type' => 'sales_order', 'title' => 'ERP sales order requested',
                'description' => $order['order_number'], 'reference_type' => 'sales_order', 'reference_id' => $order['id'],
            ]);
        });

        $fresh = $this->findOpportunity($ctx, $id);
        $fresh->erp_sales_order_status = $order['status'];

        return [
            'opportunity' => (array) $fresh,
            'sales_order' => $order,
            'quotation_accepted' => (bool) $quotation && $quotation->status === 'accepted',
            'sales_order_confirmed' => $order['status'] === 'confirmed',
        ];
    }

    // ---------- Quotations ----------

    public function getQuotations(TenantContext $ctx, array $filters = []): array
    {
        $q = $this->db()->table('crm_quotations')->where('tenant_id', $ctx->tenantId);
        if (! empty($filters['status'])) {
            $q->where('status', $filters['status']);
        }
        $rows = $q->orderByDesc('created_at')->get();

        return $rows->map(function ($row) {
            $data = (array) $row;
            $data['items'] = $this->db()->table('crm_quotation_items')->where('quotation_id', $row->id)->get()->map(fn ($i) => (array) $i)->all();

            return $data;
        })->all();
    }

    public function findQuotation(TenantContext $ctx, string $id): array
    {
        $row = $this->db()->table('crm_quotations')->where('tenant_id', $ctx->tenantId)->where('id', $id)->first();
        if (! $row) {
            $this->notFound('Quotation');
        }
        $data = (array) $row;
        $data['items'] = $this->db()->table('crm_quotation_items')->where('quotation_id', $id)->get()->map(fn ($i) => (array) $i)->all();

        return $data;
    }

    public function createQuotation(TenantContext $ctx, array $data, string $userId): array
    {
        $items = $data['items'] ?? [];
        if (count($items) === 0) {
            throw ValidationException::withMessages(['items' => ['At least one item is required.']]);
        }

        $id = $this->uuid();
        $subtotalCents = 0;
        $discountCents = 0;
        $taxCents = 0;
        $lines = [];

        foreach ($items as $item) {
            $quantity = (float) ($item['quantity'] ?? 1);
            $unitPrice = $item['unit_price'] ?? 0;
            $discount = (float) ($item['discount_percent'] ?? 0);
            $taxRate = (float) ($item['tax_rate'] ?? 0);
            if ($quantity <= 0 || (float) $unitPrice < 0 || $discount < 0 || $discount > 100) {
                throw ValidationException::withMessages(['items' => ['Invalid item quantity, price or discount.']]);
            }
            $gross = Money::multiply($unitPrice, $quantity);
            $discountAmount = Money::percentOf($gross, $discount);
            $net = Money::fromCents(Money::toCents($gross) - Money::toCents($discountAmount));
            $taxAmount = Money::percentOf($net, $taxRate);
            $lineTotal = Money::sum([$net, $taxAmount]);

            $subtotalCents += Money::toCents($gross);
            $discountCents += Money::toCents($discountAmount);
            $taxCents += Money::toCents($taxAmount);

            $lines[] = [
                'id' => $this->uuid(),
                'quotation_id' => $id,
                'product_id' => $item['product_id'] ?? null,
                'description' => $item['description'] ?? '',
                'quantity' => $quantity,
                'unit_price' => Money::normalize($unitPrice),
                'discount_percent' => number_format($discount, 2, '.', ''),
                'tax_rate' => number_format($taxRate, 2, '.', ''),
                'line_total' => $lineTotal,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        $total = Money::fromCents($subtotalCents - $discountCents + $taxCents);
        $quotationNumber = $data['quotation_number'] ?? 'QTN-'.strtoupper(substr($id, 0, 8));
        $record = [
            'id' => $id,
            'tenant_id' => $ctx->tenantId,
            'company_id' => $data['company_id'] ?? null,
            'quotation_number' => $quotationNumber,
            'opportunity_id' => $data['opportunity_id'] ?? null,
            'contact_id' => $data['contact_id'] ?? null,
            'lead_id' => $data['lead_id'] ?? null,
            'erp_customer_id' => $data['erp_customer_id'] ?? null,
            'origin' => $data['origin'] ?? 'crm',
            'status' => 'draft',
            'subtotal' => Money::fromCents($subtotalCents),
            'discount_amount' => Money::fromCents($discountCents),
            'tax_amount' => Money::fromCents($taxCents),
            'total' => $total,
            'currency' => $data['currency'] ?? 'USD',
            'valid_until' => $data['valid_until'] ?? null,
            'terms_conditions' => $data['terms_conditions'] ?? null,
            'approval_status' => 'pending',
            'revision' => 1,
            'created_by' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $this->db()->transaction(function () use ($id, $record, $lines, $ctx) {
            $this->db()->table('crm_quotations')->insert($record);
            $this->db()->table('crm_quotation_items')->insert($lines);
            $this->timeline($ctx, [
                'lead_id' => $record['lead_id'], 'contact_id' => $record['contact_id'],
                'erp_customer_id' => $record['erp_customer_id'], 'company_id' => $record['company_id'],
                'type' => 'quotation', 'title' => 'Quotation created', 'description' => $record['quotation_number'],
                'reference_type' => 'quotation', 'reference_id' => $id,
            ]);
        });

        return $this->findQuotation($ctx, $id);
    }

    public function approveQuotation(TenantContext $ctx, string $id): array
    {
        $this->findQuotation($ctx, $id);
        $this->db()->table('crm_quotations')->where('tenant_id', $ctx->tenantId)->where('id', $id)->update([
            'approval_status' => 'approved', 'status' => 'sent', 'updated_at' => now(),
        ]);

        return $this->findQuotation($ctx, $id);
    }

    public function acceptQuotation(TenantContext $ctx, string $id): array
    {
        $quotation = $this->findQuotation($ctx, $id);
        if (in_array($quotation['status'], ['converted', 'rejected', 'expired'], true)) {
            throw ValidationException::withMessages(['status' => ['Quotation cannot be accepted in its current status.']]);
        }
        $this->db()->table('crm_quotations')->where('tenant_id', $ctx->tenantId)->where('id', $id)->update([
            'status' => 'accepted', 'accepted_at' => now(), 'updated_at' => now(),
        ]);
        $this->timeline($ctx, [
            'erp_customer_id' => $quotation['erp_customer_id'], 'company_id' => $quotation['company_id'],
            'lead_id' => $quotation['lead_id'], 'contact_id' => $quotation['contact_id'],
            'type' => 'quotation', 'title' => 'Quotation accepted', 'description' => $quotation['quotation_number'],
            'reference_type' => 'quotation', 'reference_id' => $id,
        ]);

        return $this->findQuotation($ctx, $id);
    }

    public function reviseQuotation(TenantContext $ctx, string $id, array $data, string $userId): array
    {
        $old = $this->findQuotation($ctx, $id);
        $newData = array_merge([
            'opportunity_id' => $old['opportunity_id'], 'contact_id' => $old['contact_id'], 'lead_id' => $old['lead_id'],
            'erp_customer_id' => $old['erp_customer_id'], 'company_id' => $old['company_id'], 'currency' => $old['currency'],
            'valid_until' => $old['valid_until'], 'terms_conditions' => $old['terms_conditions'],
        ], $data);
        $newData['quotation_number'] = $old['quotation_number'].'-R'.($old['revision'] + 1);
        $new = $this->createQuotation($ctx, $newData, $userId);
        $this->db()->table('crm_quotations')->where('id', $new['id'])->update(['revision' => $old['revision'] + 1, 'updated_at' => now()]);
        $this->db()->table('crm_quotations')->where('id', $id)->update(['status' => 'superseded', 'updated_at' => now()]);

        return $this->findQuotation($ctx, $new['id']);
    }

    // ---------- Activities ----------

    public function getActivities(TenantContext $ctx, array $filters = []): array
    {
        $q = $this->db()->table('crm_activities')->where('tenant_id', $ctx->tenantId);
        foreach (['type', 'lead_id', 'contact_id', 'opportunity_id', 'erp_customer_id'] as $f) {
            if (! empty($filters[$f])) {
                $q->where($f, $filters[$f]);
            }
        }
        if (! empty($filters['follow_ups'])) {
            $q->whereNull('completed_at');
        }

        return $q->orderByDesc('due_at')->get()->map(fn ($r) => (array) $r)->all();
    }

    public function createActivity(TenantContext $ctx, array $data, string $userId): array
    {
        $id = $this->uuid();
        $record = [
            'id' => $id,
            'tenant_id' => $ctx->tenantId,
            'company_id' => $data['company_id'] ?? null,
            'type' => $data['type'],
            'subject' => $data['subject'],
            'description' => $data['description'] ?? null,
            'due_at' => $data['due_at'] ?? null,
            'completed_at' => $data['completed_at'] ?? null,
            'reminder_at' => $data['reminder_at'] ?? null,
            'assigned_to' => $data['assigned_to'] ?? $userId,
            'lead_id' => $data['lead_id'] ?? null,
            'contact_id' => $data['contact_id'] ?? null,
            'opportunity_id' => $data['opportunity_id'] ?? null,
            'erp_customer_id' => $data['erp_customer_id'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ];
        $this->db()->table('crm_activities')->insert($record);
        $this->timeline($ctx, [
            'lead_id' => $record['lead_id'], 'contact_id' => $record['contact_id'],
            'erp_customer_id' => $record['erp_customer_id'], 'company_id' => $record['company_id'],
            'type' => $record['type'], 'title' => $record['subject'], 'description' => $record['description'],
            'occurred_at' => $record['due_at'] ?? now(),
            'reference_type' => 'activity', 'reference_id' => $id,
        ]);

        return $record;
    }

    public function completeActivity(TenantContext $ctx, string $id): array
    {
        $activity = $this->db()->table('crm_activities')->where('tenant_id', $ctx->tenantId)->where('id', $id)->first();
        if (! $activity) {
            $this->notFound('Activity');
        }
        $this->db()->table('crm_activities')->where('id', $id)->update(['completed_at' => now(), 'updated_at' => now()]);

        return (array) $this->db()->table('crm_activities')->where('id', $id)->first();
    }

    // ---------- Timeline ----------

    public function timelineForCustomer(TenantContext $ctx, string $customerId, int $limit = 200): array
    {
        return $this->db()->table('crm_timeline_entries')
            ->where('tenant_id', $ctx->tenantId)
            ->where(function ($q) use ($customerId) {
                $q->where('erp_customer_id', $customerId)->orWhere('reference_id', $customerId);
            })
            ->orderByDesc('occurred_at')
            ->limit($limit)
            ->get()
            ->map(function ($row) {
                $data = (array) $row;
                $data['metadata'] = $data['metadata'] ? json_decode($data['metadata'], true) : null;

                return $data;
            })->all();
    }
}
