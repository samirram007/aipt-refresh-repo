<?php

namespace App\Modules\TenantTransactional\v1\VoucherReference\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantTransactional\v1\VoucherReference\Contracts\VoucherReferenceServiceInterface;
use App\Modules\TenantTransactional\v1\VoucherReference\Requests\VoucherReferenceRequest;
use App\Modules\TenantTransactional\v1\VoucherReference\Resources\VoucherReferenceCollection;
use App\Modules\TenantTransactional\v1\VoucherReference\Resources\VoucherReferenceResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class VoucherReferenceController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected VoucherReferenceServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new VoucherReferenceCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new VoucherReferenceResource($data);
    }

    public function store(VoucherReferenceRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new VoucherReferenceResource($data, $messages = 'VoucherReference created successfully');
    }

    public function update(VoucherReferenceRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new VoucherReferenceResource($data, $messages = 'VoucherReference updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'VoucherReference deleted successfully' : 'VoucherReference not found',
        ]);
    }
}
