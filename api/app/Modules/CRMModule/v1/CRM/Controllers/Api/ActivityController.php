<?php

namespace App\Modules\CRMModule\v1\CRM\Controllers\Api;

use App\Modules\CRMModule\v1\CRM\Services\CRMService;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ActivityController extends Controller
{
    public function __construct(private CRMService $service) {}

    public function index(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);

        return response()->json(['data' => $this->service->getActivities($ctx, $request->only(['type', 'lead_id', 'contact_id', 'opportunity_id', 'erp_customer_id', 'follow_ups']))]);
    }

    public function store(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'type' => 'required|string|in:call,meeting,email,task,follow_up,note',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_at' => 'nullable|date',
            'completed_at' => 'nullable|date',
            'reminder_at' => 'nullable|date',
            'assigned_to' => 'nullable|uuid',
            'lead_id' => 'nullable|uuid',
            'contact_id' => 'nullable|uuid',
            'opportunity_id' => 'nullable|uuid',
            'erp_customer_id' => 'nullable|uuid',
            'company_id' => 'nullable|uuid',
        ]);

        return response()->json(['data' => $this->service->createActivity($ctx, $data, $ctx->userId)], 201);
    }

    public function complete(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);

        return response()->json(['data' => $this->service->completeActivity($ctx, $id)]);
    }
}
