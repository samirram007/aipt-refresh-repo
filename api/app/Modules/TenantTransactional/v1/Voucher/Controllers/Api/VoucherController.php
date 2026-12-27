<?php

namespace App\Modules\TenantTransactional\v1\Voucher\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantTransactional\v1\Voucher\Contracts\VoucherServiceInterface;
use App\Modules\TenantTransactional\v1\Voucher\Requests\VoucherRequest;
use App\Modules\TenantTransactional\v1\Voucher\Resources\VoucherCollection;
use App\Modules\TenantTransactional\v1\Voucher\Resources\VoucherPrintResource;
use App\Modules\TenantTransactional\v1\Voucher\Resources\VoucherResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class VoucherController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected VoucherServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        // dd($data);
        return new VoucherCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new VoucherResource($data);
    }

    public function store(VoucherRequest $request): SuccessResource
    {

        $data = $this->service->store($request->validated());

        return new VoucherResource($data, $messages = 'Voucher created successfully');
    }

    public function update(VoucherRequest $request, string $id): SuccessResource
    {
        // dd($id, $request->validated());
        $data = $this->service->update($request->validated(), $id);

        return new VoucherResource($data, $messages = 'Voucher updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'Voucher deleted successfully' : 'Voucher not found',
        ]);
    }

    public function print(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new VoucherPrintResource($data);
    }
}
