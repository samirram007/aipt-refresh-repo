<?php

namespace App\Modules\CRMModule\v1\CRM\Controllers\Api;

use App\Modules\CRMModule\v1\CRM\Services\CRMService;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class LeadController extends Controller
{
    public function __construct(private CRMService $service) {}

    public function index(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);

        return response()->json(['data' => $this->service->getLeads($ctx, $request->only(['status', 'search']))]);
    }

    public function store(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company' => 'required|string|max:255',
            'status' => 'nullable|string|in:new,contacted,qualified,unqualified,converted,lost',
            'source' => 'nullable|string|max:100',
            'score' => 'nullable|integer|min:0|max:100',
            'value' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'assigned_to' => 'nullable|uuid',
            'company_id' => 'nullable|uuid',
        ]);

        $result = $this->service->createLead($ctx, $data, $ctx->userId);

        return response()->json([
            'data' => $result['lead'],
            'duplicate_detected' => $result['duplicate_detected'],
        ], $result['duplicate_detected'] ? 200 : 201);
    }

    public function show(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);

        return response()->json(['data' => (array) $this->service->findLead($ctx, $id)]);
    }

    public function update(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company' => 'sometimes|string|max:255',
            'status' => 'sometimes|string|in:new,contacted,qualified,unqualified,converted,lost',
            'source' => 'nullable|string|max:100',
            'score' => 'nullable|integer|min:0|max:100',
            'value' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'assigned_to' => 'nullable|uuid',
            'company_id' => 'nullable|uuid',
        ]);

        return response()->json(['data' => $this->service->updateLead($ctx, $id, $data)]);
    }

    public function qualify(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate(['score' => 'nullable|integer|min:0|max:100', 'notes' => 'nullable|string']);

        return response()->json(['data' => $this->service->qualifyLead($ctx, $id, $data)]);
    }

    public function convert(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'company_id' => 'required|uuid',
            'customer_code' => 'nullable|string|max:50',
            'idempotency_key' => 'nullable|string|max:255',
            'correlation_id' => 'nullable|string|max:255',
        ]);
        $data['idempotency_key'] ??= $request->header('Idempotency-Key');

        $result = $this->service->convertLead($ctx, $id, $data, $ctx->userId);

        return response()->json($result, isset($result['idempotent_replay']) ? 200 : 201);
    }

    public function destroy(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);
        $this->service->findLead($ctx, $id);
        DB::connection('tenant')->table('crm_leads')->where('tenant_id', $ctx->tenantId)->where('id', $id)->delete();

        return response()->json(['message' => 'Lead deleted']);
    }
}
