<?php

namespace App\Modules\CRMModule\v1\CRM\Controllers\Api;

use App\Modules\CRMModule\v1\CRM\Services\CRMService;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ContactController extends Controller
{
    public function __construct(private CRMService $service) {}

    public function index(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);

        return response()->json(['data' => $this->service->getContacts($ctx, $request->only(['type', 'search']))]);
    }

    public function store(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:100',
            'type' => 'nullable|string|in:customer,vendor,both',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'preferences' => 'nullable|array',
            'crm_company_id' => 'nullable|uuid',
            'company_id' => 'nullable|uuid',
        ]);

        return response()->json(['data' => $this->service->createContact($ctx, $data)], 201);
    }

    public function show(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);

        return response()->json(['data' => (array) $this->service->findContact($ctx, $id)]);
    }

    public function update(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:100',
            'type' => 'nullable|string|in:customer,vendor,both',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'preferences' => 'nullable|array',
            'crm_company_id' => 'nullable|uuid',
            'company_id' => 'nullable|uuid',
        ]);

        return response()->json(['data' => $this->service->updateContact($ctx, $id, $data)]);
    }

    public function destroy(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);
        $this->service->deleteContact($ctx, $id);

        return response()->json(['message' => 'Contact deleted']);
    }
}
