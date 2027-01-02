<?php

namespace App\Modules\TransactionModules\v1\VoucherPaymentMode\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TransactionModules\v1\VoucherPaymentMode\Facades\VoucherPaymentModeFacade;
use App\Modules\TransactionModules\v1\VoucherPaymentMode\Requests\VoucherPaymentModeRequest;
use App\Modules\TransactionModules\v1\VoucherPaymentMode\Resources\VoucherPaymentModeCollection;
use App\Modules\TransactionModules\v1\VoucherPaymentMode\Resources\VoucherPaymentModeResource;
use App\Traits\ApiResponseTrait;

class VoucherPaymentModeController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = VoucherPaymentModeFacade::getAll();

        return new VoucherPaymentModeCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = VoucherPaymentModeFacade::getById($id);

        return new VoucherPaymentModeResource($data);
    }

    public function store(VoucherPaymentModeRequest $request): SuccessResource
    {
        $data = VoucherPaymentModeFacade::store($request->validated());

        return new VoucherPaymentModeResource($data, $messages = 'VoucherPaymentMode created successfully');
    }

    public function update(VoucherPaymentModeRequest $request, string $id): SuccessResource
    {
        $data = VoucherPaymentModeFacade::update($request->validated(), $id);

        return new VoucherPaymentModeResource($data, $messages = 'VoucherPaymentMode updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = VoucherPaymentModeFacade::delete($id);

        return new SuccessResource(null, $result ? 'VoucherPaymentMode deleted successfully' : 'VoucherPaymentMode not found', $result ? 200 : 404);
    }
}
