<?php

namespace App\Modules\CentralModule\v1\Platform\Controllers\Api;

use App\Modules\CentralModule\v1\Platform\Services\DomainService;
use App\Support\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DomainController extends Controller
{
    public function __construct(private DomainService $domains) {}

    public function check(Request $request): JsonResponse
    {
        $data = $request->validate([
            'domain' => ['required', 'string', 'max:253'],
        ]);

        $domain = strtolower(trim((string) $data['domain']));

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Domain availability checked',
            'data' => [
                'domain' => $domain,
                'available' => $this->domains->checkAvailability($domain),
            ],
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        $context = TenantContext::fromRequest($request);
        $domains = $this->domains->listForTenant($context->tenantId)
            ->map(fn ($domain) => $this->domains->toArray($domain))
            ->values()
            ->all();

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Domains fetched successfully',
            'data' => $domains,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $context = TenantContext::fromRequest($request);

        $data = $request->validate([
            'domain' => [
                'required',
                'string',
                'max:253',
                'regex:/^(?=.{1,253}$)([a-z0-9]([a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/',
            ],
        ]);

        $domain = $this->domains->createForTenant($context->tenantId, (string) $data['domain']);

        return response()->json([
            'status' => true,
            'code' => 201,
            'message' => 'Domain created successfully',
            'data' => $this->domains->toArray($domain),
        ], 201);
    }

    public function destroy(Request $request, string $domainId): JsonResponse
    {
        $context = TenantContext::fromRequest($request);
        $result = $this->domains->deleteForTenant($context->tenantId, $domainId);

        return response()->json([
            'status' => $result,
            'code' => 200,
            'message' => 'Domain deleted successfully',
        ]);
    }
}
