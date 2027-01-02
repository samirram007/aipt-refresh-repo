<?php

namespace App\Modules\TransactionModules\v1\VoucherDispatchDetail\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TransactionModules\v1\VoucherDispatchDetail\Facades\VoucherDispatchDetailFacade;
use App\Modules\TransactionModules\v1\VoucherDispatchDetail\Requests\VoucherDispatchDetailRequest;
use App\Modules\TransactionModules\v1\VoucherDispatchDetail\Resources\VoucherDispatchDetailCollection;
use App\Modules\TransactionModules\v1\VoucherDispatchDetail\Resources\VoucherDispatchDetailResource;
use App\Traits\ApiResponseTrait;

class VoucherDispatchDetailController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = VoucherDispatchDetailFacade::getAll();

        return new VoucherDispatchDetailCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = VoucherDispatchDetailFacade::getById($id);

        return new VoucherDispatchDetailResource($data);
    }

    public function store(VoucherDispatchDetailRequest $request): SuccessResource
    {
        $data = VoucherDispatchDetailFacade::store($request->validated());

        return new VoucherDispatchDetailResource($data, $messages = 'VoucherDispatchDetail created successfully');
    }

    public function update(VoucherDispatchDetailRequest $request, string $id): SuccessResource
    {
        $data = VoucherDispatchDetailFacade::update($request->validated(), $id);

        return new VoucherDispatchDetailResource($data, $messages = 'VoucherDispatchDetail updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = VoucherDispatchDetailFacade::delete($id);

        return new SuccessResource(null, $result ? 'VoucherDispatchDetail deleted successfully' : 'VoucherDispatchDetail not found', $result ? 200 : 404);
    }
}
