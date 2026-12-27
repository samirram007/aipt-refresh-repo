<?php

namespace App\Modules\TenantTransactional\v1\VoucherPaymentMode\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantTransactional\v1\VoucherPaymentMode\Contracts\VoucherPaymentModeServiceInterface;
use App\Modules\TenantTransactional\v1\VoucherPaymentMode\Requests\VoucherPaymentModeRequest;
use App\Modules\TenantTransactional\v1\VoucherPaymentMode\Resources\VoucherPaymentModeCollection;
use App\Modules\TenantTransactional\v1\VoucherPaymentMode\Resources\VoucherPaymentModeResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class VoucherPaymentModeController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected VoucherPaymentModeServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new VoucherPaymentModeCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new VoucherPaymentModeResource($data);
    }

    public function store(VoucherPaymentModeRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new VoucherPaymentModeResource($data, $messages = 'VoucherPaymentMode created successfully');
    }

    public function update(VoucherPaymentModeRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new VoucherPaymentModeResource($data, $messages = 'VoucherPaymentMode updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'VoucherPaymentMode deleted successfully' : 'VoucherPaymentMode not found',
        ]);
    }
}
