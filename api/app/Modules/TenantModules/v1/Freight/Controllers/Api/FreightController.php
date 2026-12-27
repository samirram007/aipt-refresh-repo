<?php

namespace App\Modules\TenantModules\v1\Freight\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\Freight\Contracts\FreightServiceInterface;
use App\Modules\TenantModules\v1\Freight\Requests\FreightRequest;
use App\Modules\TenantModules\v1\Freight\Resources\FreightCollection;
use App\Modules\TenantModules\v1\Freight\Resources\FreightResource;
use App\Modules\TenantTransactional\v1\Voucher\Resources\VoucherCollection;
use App\Modules\TenantTransactional\v1\Voucher\Resources\VoucherResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class FreightController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected FreightServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new FreightCollection($data);
    }

    public function delivery_note(): SuccessCollection
    {
        $data = $this->service->getDeliveryNote();

        return new VoucherCollection($data);
    }

    public function storage_unit_wise(): SuccessCollection
    {
        $data = $this->service->storage_unitWiseReport();

        return new SuccessCollection($data);
    }

    public function transporter_wise(): SuccessCollection
    {
        $data = $this->service->transporterWiseReport();

        return new VoucherCollection($data);
    }

    public function vehicle_wise(): SuccessCollection
    {
        $data = $this->service->vehicleWiseReport();

        return new VoucherCollection($data);
    }

    public function voucher_wise(): SuccessCollection
    {
        $data = $this->service->voucherWiseReport();

        return new VoucherCollection($data);
    }

    public function billing_preference(): SuccessCollection
    {
        $data = $this->service->billingPreferenceReport();

        return new SuccessCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new FreightResource($data);
    }

    public function store(FreightRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new VoucherResource($data, $messages = 'Freight created successfully');
    }

    public function update(FreightRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new FreightResource($data, $messages = 'Freight updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'Freight deleted successfully' : 'Freight not found',
        ]);
    }
}
