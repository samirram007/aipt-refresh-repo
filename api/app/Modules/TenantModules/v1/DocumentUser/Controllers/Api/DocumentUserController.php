<?php

namespace App\Modules\TenantModules\v1\DocumentUser\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Modules\TenantModules\v1\DocumentUser\Contracts\DocumentUserServiceInterface;
use App\Modules\TenantModules\v1\DocumentUser\Requests\DocumentUserRequest;
use App\Modules\TenantModules\v1\DocumentUser\Resources\DocumentUserResource;
use App\Support\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DocumentUserController extends Controller
{
    public function __construct(protected DocumentUserServiceInterface $service) {}

    public function index(Request $request, string $documentId): JsonResponse
    {
        $context = TenantContext::fromRequest($request);
        $shares = $this->service->listForDocument($context, $documentId);

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Document shares fetched successfully',
            'data' => DocumentUserResource::collection($shares),
        ]);
    }

    public function store(DocumentUserRequest $request, string $documentId): JsonResponse
    {
        $context = TenantContext::fromRequest($request);
        $share = $this->service->share($context, $documentId, $request->validated());

        return response()->json([
            'status' => true,
            'code' => 201,
            'message' => 'Document shared successfully',
            'data' => DocumentUserResource::make($share),
        ], 201);
    }

    public function update(DocumentUserRequest $request, string $documentId, string $userId): JsonResponse
    {
        $context = TenantContext::fromRequest($request);
        $share = $this->service->updateShare($context, $documentId, $userId, $request->validated());

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Document share updated successfully',
            'data' => DocumentUserResource::make($share),
        ]);
    }

    public function destroy(Request $request, string $documentId, string $userId): JsonResponse
    {
        $context = TenantContext::fromRequest($request);
        $result = $this->service->removeShare($context, $documentId, $userId);

        return response()->json([
            'status' => $result,
            'code' => 200,
            'message' => 'Document share removed successfully',
        ]);
    }
}
