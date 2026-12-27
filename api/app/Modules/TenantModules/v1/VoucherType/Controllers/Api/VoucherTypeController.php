<?php

namespace App\Modules\TenantModules\v1\VoucherType\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\VoucherType\Contracts\VoucherTypeServiceInterface;
use App\Modules\TenantModules\v1\VoucherType\Requests\VoucherTypeRequest;
use App\Modules\TenantModules\v1\VoucherType\Resources\VoucherTypeCollection;
use App\Modules\TenantModules\v1\VoucherType\Resources\VoucherTypeResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class VoucherTypeController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected VoucherTypeServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new VoucherTypeCollection($data);
    }

    public function show(string $id): ?SuccessResource
    {
        $data = $this->service->getById($id);

        return new VoucherTypeResource($data, $message = 'VoucherType retrieved successfully');

    }

    public function store(VoucherTypeRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new VoucherTypeResource($data, $message = 'VoucherType created successfully');

    }

    public function update(VoucherTypeRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new VoucherTypeResource($data, $message = 'VoucherType updated successfully');

    }

    public function destroy(string $id): JsonResponse
    {
        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'VoucherType deleted successfully' : 'VoucherType not found',
        ]);
    }
}
