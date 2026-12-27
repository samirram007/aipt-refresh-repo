<?php

namespace App\Modules\TenantTransactional\v1\ReceiptVoucher\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantTransactional\v1\ReceiptVoucher\Contracts\ReceiptVoucherServiceInterface;
use App\Modules\TenantTransactional\v1\ReceiptVoucher\Requests\FreightReceiptVoucherRequest;
use App\Modules\TenantTransactional\v1\ReceiptVoucher\Requests\ReceiptVoucherRequest;
use App\Modules\TenantTransactional\v1\ReceiptVoucher\Resources\ReceiptVoucherResource;
use App\Modules\TenantTransactional\v1\Voucher\Resources\VoucherCollection;
use App\Modules\TenantTransactional\v1\Voucher\Resources\VoucherResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class ReceiptVoucherController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected ReceiptVoucherServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new VoucherCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new VoucherResource($data);
    }

    public function store(ReceiptVoucherRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new ReceiptVoucherResource($data, $messages = 'ReceiptVoucher created successfully');
    }

    public function update(ReceiptVoucherRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new ReceiptVoucherResource($data, $messages = 'ReceiptVoucher updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'ReceiptVoucher deleted successfully' : 'ReceiptVoucher not found',
        ]);
    }

    public function freightReceiptVouchers(int $freight_id): SuccessCollection
    {
        $data = $this->service->getFreightReceiptByFreightId($freight_id);

        // dd($data);
        return new VoucherCollection($data);
    }

    public function storeFreightReceiptVoucher(FreightReceiptVoucherRequest $request): SuccessResource
    {
        // dd($request->validated());
        $data = $this->service->storeFreightReceiptVoucher($request->validated());

        return new VoucherResource($data, $messages = 'Freight ReceiptVoucher created successfully');
    }
}
