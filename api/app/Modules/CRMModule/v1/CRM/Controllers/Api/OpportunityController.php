<?php

namespace App\Modules\CRMModule\v1\CRM\Controllers\Api;

use App\Modules\CRMModule\v1\CRM\Services\CRMService;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class OpportunityController extends Controller
{
    public function __construct(private CRMService $service) {}

    public function index(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);

        return response()->json(['data' => $this->service->getOpportunities($ctx, $request->only(['status', 'stage']))]);
    }

    public function store(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'lead_id' => 'nullable|uuid',
            'contact_id' => 'nullable|uuid',
            'crm_company_id' => 'nullable|uuid',
            'erp_customer_id' => 'nullable|uuid',
            'company_id' => 'nullable|uuid',
            'value' => 'nullable|numeric|min:0',
            'expected_close_date' => 'nullable|date',
            'sales_rep_id' => 'nullable|uuid',
            'stage' => 'nullable|string|max:100',
            'probability' => 'nullable|integer|min:0|max:100',
            'products' => 'nullable|array',
            'competitors' => 'nullable|array',
            'loss_reason' => 'nullable|string',
            'status' => 'nullable|string|in:open,qualified,won,lost',
        ]);

        return response()->json(['data' => $this->service->createOpportunity($ctx, $data, $ctx->userId)], 201);
    }

    public function show(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);

        return response()->json(['data' => (array) $this->service->findOpportunity($ctx, $id)]);
    }

    public function update(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'lead_id' => 'nullable|uuid',
            'contact_id' => 'nullable|uuid',
            'crm_company_id' => 'nullable|uuid',
            'erp_customer_id' => 'nullable|uuid',
            'company_id' => 'nullable|uuid',
            'value' => 'nullable|numeric|min:0',
            'expected_close_date' => 'nullable|date',
            'sales_rep_id' => 'nullable|uuid',
            'stage' => 'nullable|string|max:100',
            'probability' => 'nullable|integer|min:0|max:100',
            'products' => 'nullable|array',
            'competitors' => 'nullable|array',
            'loss_reason' => 'nullable|string',
            'status' => 'nullable|string|in:open,qualified,won,lost',
        ]);

        return response()->json(['data' => $this->service->updateOpportunity($ctx, $id, $data)]);
    }

    public function submitOrder(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'company_id' => 'nullable|uuid',
            'customer_id' => 'nullable|uuid',
            'quotation_id' => 'nullable|uuid',
            'fiscal_year_id' => 'nullable|uuid',
            'idempotency_key' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'items' => 'nullable|array',
            'items.*.product_id' => 'required_with:items|uuid',
            'items.*.quantity' => 'required_with:items|numeric|min:0.001',
            'items.*.unit_price' => 'nullable|numeric|min:0',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
            'items.*.tax_rate' => 'nullable|numeric|min:0',
            'items.*.description' => 'nullable|string',
        ]);
        $data['idempotency_key'] ??= $request->header('Idempotency-Key');

        $result = $this->service->submitOpportunityOrder($ctx, $id, $data, $ctx->userId);

        return response()->json($result, isset($result['idempotent_replay']) ? 200 : 201);
    }

    public function qualify(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate(['probability' => 'nullable|integer|min:0|max:100', 'stage' => 'nullable|string']);
        $data['status'] = 'qualified';

        return response()->json(['data' => $this->service->updateOpportunity($ctx, $id, $data)]);
    }

    public function destroy(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);
        $this->service->deleteOpportunity($ctx, $id);

        return response()->json(['message' => 'Opportunity deleted']);
    }
}
