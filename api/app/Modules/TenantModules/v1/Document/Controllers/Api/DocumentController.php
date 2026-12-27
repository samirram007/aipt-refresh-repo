<?php

namespace App\Modules\TenantModules\v1\Document\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Modules\TenantModules\v1\Document\Contracts\DocumentServiceInterface;
use App\Modules\TenantModules\v1\Document\Models\Document;
use App\Modules\TenantModules\v1\Document\Requests\DocumentRequest;
use App\Modules\TenantModules\v1\Document\Requests\DocumentUploadRequest;
use App\Modules\TenantModules\v1\Document\Requests\UpdateDocumentStatusRequest;
use App\Modules\TenantModules\v1\Document\Resources\DocumentResource;
use App\Modules\TenantModules\v1\Document\Support\DocumentMeta;
use App\Modules\TenantModules\v1\User\Models\User;
use App\Support\TenantContext;
use App\Support\TenantStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function __construct(protected DocumentServiceInterface $service) {}

    public function index(Request $request): JsonResponse
    {
        $context = TenantContext::fromRequest($request);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'documentType' => ['nullable', 'string', 'max:100'],
            'documentStatus' => ['nullable', 'string', 'max:100'],
            'ownerId' => ['nullable', 'uuid'],
            'voucherId' => ['nullable', 'uuid'],
            'companyId' => ['nullable', 'uuid'],
            'sortBy' => ['nullable', 'in:title,documentType,documentStatus,createdAt,updatedAt'],
            'sortDir' => ['nullable', 'in:asc,desc'],
            'page' => ['nullable', 'integer', 'min:1'],
            'perPage' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $result = $this->service->list($context, $filters);

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Documents fetched successfully',
            'data' => DocumentResource::collection($result['items']),
            'meta' => $result['meta'],
        ]);
    }

    public function meta(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Document metadata fetched successfully',
            'data' => DocumentMeta::toArray(),
        ]);
    }

    public function shareableUsers(Request $request): JsonResponse
    {
        $context = TenantContext::fromRequest($request);
        $search = (string) $request->query('search', '');

        $users = User::query()
            ->where('tenant_id', $context->tenantId)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($where) use ($search) {
                    $where->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('name')
            ->limit(50)
            ->get()
            ->map(static fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ])
            ->values()
            ->all();

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Users fetched successfully',
            'data' => $users,
        ]);
    }

    public function show(Request $request, string $documentId): JsonResponse
    {
        $context = TenantContext::fromRequest($request);
        $document = $this->service->getById($context, $documentId);

        return $this->itemResponse($document, 'Document fetched successfully');
    }

    public function store(DocumentRequest $request): JsonResponse
    {
        $context = TenantContext::fromRequest($request);
        $document = $this->service->store($context, $request->validated(), $request->file('file'));

        return $this->itemResponse($document, 'Document created successfully', 201);
    }

    public function update(DocumentRequest $request, string $documentId): JsonResponse
    {
        $context = TenantContext::fromRequest($request);
        $document = $this->service->update($context, $documentId, $request->validated(), $request->file('file'));

        return $this->itemResponse($document, 'Document updated successfully');
    }

    public function uploadFile(DocumentUploadRequest $request, string $documentId): JsonResponse
    {
        $context = TenantContext::fromRequest($request);
        $document = $this->service->uploadFile($context, $documentId, $request->file('file'));

        return $this->itemResponse($document, 'Document file uploaded successfully');
    }

    public function changeStatus(UpdateDocumentStatusRequest $request, string $documentId): JsonResponse
    {
        $context = TenantContext::fromRequest($request);
        $document = $this->service->changeStatus($context, $documentId, (string) $request->validated('documentStatus'));

        return $this->itemResponse($document, 'Document status updated successfully');
    }

    public function download(Request $request, string $documentId): StreamedResponse
    {
        $context = TenantContext::fromRequest($request);
        $result = $this->service->download($context, $documentId);
        TenantStorage::configure($context->tenantId);

        return TenantStorage::disk()->download($result['path'], $result['name']);
    }

    public function destroy(Request $request, string $documentId): JsonResponse
    {
        $context = TenantContext::fromRequest($request);
        $result = $this->service->delete($context, $documentId);

        return response()->json([
            'status' => $result,
            'code' => $result ? 200 : 404,
            'message' => $result ? 'Document deleted successfully' : 'Document not found',
        ]);
    }

    private function itemResponse(Document $document, string $message, int $code = 200): JsonResponse
    {
        return response()->json([
            'status' => true,
            'code' => $code,
            'message' => $message,
            'data' => DocumentResource::make($document),
        ], $code);
    }
}
