<?php

namespace App\Modules\BaseModules\v1\Freight\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Freight\Facades\FreightFacade;
use App\Modules\BaseModules\v1\Freight\Requests\FreightRequest;
use App\Modules\BaseModules\v1\Freight\Resources\FreightCollection;
use App\Modules\BaseModules\v1\Freight\Resources\FreightResource;
use App\Modules\TransactionModules\v1\Voucher\Resources\VoucherCollection;
use App\Modules\TransactionModules\v1\Voucher\Resources\VoucherResource;
use App\Traits\ApiResponseTrait;

class FreightController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = FreightFacade::getAll();

        return new FreightCollection($data);
    }

    public function delivery_note(): SuccessCollection
    {
        $data = FreightFacade::getDeliveryNote();

        return new VoucherCollection($data);
    }

    public function storage_unit_wise(): SuccessCollection
    {
        $data = FreightFacade::storage_unitWiseReport();

        return new SuccessCollection($data);
    }

    public function transporter_wise(): SuccessCollection
    {
        $data = FreightFacade::transporterWiseReport();

        return new VoucherCollection($data);
    }

    public function vehicle_wise(): SuccessCollection
    {
        $data = FreightFacade::vehicleWiseReport();

        return new VoucherCollection($data);
    }

    public function voucher_wise(): SuccessCollection
    {
        $data = FreightFacade::voucherWiseReport();

        return new VoucherCollection($data);
    }

    public function billing_preference(): SuccessCollection
    {
        $data = FreightFacade::billingPreferenceReport();

        return new SuccessCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = FreightFacade::getById($id);

        return new FreightResource($data);
    }

    public function store(FreightRequest $request): SuccessResource
    {
        $data = FreightFacade::store($request->validated());

        return new VoucherResource($data, $messages = 'Freight created successfully');
    }

    public function update(FreightRequest $request, string $id): SuccessResource
    {
        $data = FreightFacade::update($request->validated(), $id);

        return new FreightResource($data, $messages = 'Freight updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = FreightFacade::delete($id);

        return new SuccessResource(null, $result ? 'Freight deleted successfully' : 'Freight not found', $result ? 200 : 404);
    }
}
