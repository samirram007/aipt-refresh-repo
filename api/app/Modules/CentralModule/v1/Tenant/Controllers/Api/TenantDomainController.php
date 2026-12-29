<?php

namespace App\Modules\CentralModule\v1\Tenant\Controllers\Api;

use App\Modules\CentralModule\v1\Tenant\Facades\TenantDomainFacade;
use App\Modules\CentralModule\v1\Tenant\Resources\TenantDomainCollection;
use App\Modules\CentralModule\v1\Tenant\Resources\TenantDomainResource;
use App\Support\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TenantDomainController extends Controller
{
    public function index(Request $request): TenantDomainCollection
    {
        $tenantId = TenantContext::fromRequest($request)->tenantId;

        return new TenantDomainCollection(
            TenantDomainFacade::listForTenant($tenantId),
            'Domains fetched successfully',
        );
    }

    public function check(Request $request): JsonResponse
    {
        $data = $request->validate([
            'domain' => ['required', 'string', 'max:253'],
        ]);

        $domain = strtolower(trim((string) $data['domain']));

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Domain availability checked successfully',
            'data' => [
                'domain' => $domain,
                'available' => TenantDomainFacade::isAvailable($domain),
            ],
        ]);
    }

    public function store(Request $request): TenantDomainResource
    {
        $tenantId = TenantContext::fromRequest($request)->tenantId;

        $data = $request->validate([
            'domain' => [
                'required',
                'string',
                'max:253',
                'regex:/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/i',
            ],
        ]);

        $domain = TenantDomainFacade::create($tenantId, (string) $data['domain']);

        return new TenantDomainResource($domain, 'Domain created successfully');
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $tenantId = TenantContext::fromRequest($request)->tenantId;

        if (! TenantDomainFacade::delete($tenantId, $id)) {
            return response()->json([
                'status' => false,
                'code' => 404,
                'message' => 'Domain not found.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Domain deleted successfully',
        ]);
    }
}
