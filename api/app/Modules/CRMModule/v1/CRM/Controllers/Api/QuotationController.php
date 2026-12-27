<?php

namespace App\Modules\CRMModule\v1\CRM\Controllers\Api;

use App\Modules\CRMModule\v1\CRM\Services\CRMService;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class QuotationController extends Controller
{
    public function __construct(private CRMService $service) {}

    public function index(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);

        return response()->json(['data' => $this->service->getQuotations($ctx, $request->only(['status']))]);
    }

    public function store(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'quotation_number' => 'nullable|string|max:100',
            'company_id' => 'nullable|uuid',
            'opportunity_id' => 'nullable|uuid',
            'contact_id' => 'nullable|uuid',
            'lead_id' => 'nullable|uuid',
            'erp_customer_id' => 'nullable|uuid',
            'origin' => 'nullable|string|in:crm,erp',
            'currency' => 'nullable|string|size:3',
            'valid_until' => 'nullable|date',
            'terms_conditions' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|uuid',
            'items.*.description' => 'required|string|max:255',
            'items.*.quantity' => 'required|numeric|min:0.001',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
            'items.*.tax_rate' => 'nullable|numeric|min:0',
        ]);

        return response()->json(['data' => $this->service->createQuotation($ctx, $data, $ctx->userId)], 201);
    }

    public function show(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);

        return response()->json(['data' => $this->service->findQuotation($ctx, $id)]);
    }

    public function approve(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);

        return response()->json(['data' => $this->service->approveQuotation($ctx, $id)]);
    }

    public function accept(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);

        return response()->json(['data' => $this->service->acceptQuotation($ctx, $id)]);
    }

    public function revise(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|uuid',
            'items.*.description' => 'required|string|max:255',
            'items.*.quantity' => 'required|numeric|min:0.001',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
            'items.*.tax_rate' => 'nullable|numeric|min:0',
            'valid_until' => 'nullable|date',
            'terms_conditions' => 'nullable|string',
        ]);

        return response()->json(['data' => $this->service->reviseQuotation($ctx, $id, $data, $ctx->userId)], 201);
    }
}
