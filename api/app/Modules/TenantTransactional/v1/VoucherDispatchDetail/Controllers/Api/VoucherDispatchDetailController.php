<?php

namespace App\Modules\TenantTransactional\v1\VoucherDispatchDetail\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantTransactional\v1\VoucherDispatchDetail\Contracts\VoucherDispatchDetailServiceInterface;
use App\Modules\TenantTransactional\v1\VoucherDispatchDetail\Requests\VoucherDispatchDetailRequest;
use App\Modules\TenantTransactional\v1\VoucherDispatchDetail\Resources\VoucherDispatchDetailCollection;
use App\Modules\TenantTransactional\v1\VoucherDispatchDetail\Resources\VoucherDispatchDetailResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class VoucherDispatchDetailController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected VoucherDispatchDetailServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new VoucherDispatchDetailCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new VoucherDispatchDetailResource($data);
    }

    public function store(VoucherDispatchDetailRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new VoucherDispatchDetailResource($data, $messages = 'VoucherDispatchDetail created successfully');
    }

    public function update(VoucherDispatchDetailRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new VoucherDispatchDetailResource($data, $messages = 'VoucherDispatchDetail updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'VoucherDispatchDetail deleted successfully' : 'VoucherDispatchDetail not found',
        ]);
    }
}
