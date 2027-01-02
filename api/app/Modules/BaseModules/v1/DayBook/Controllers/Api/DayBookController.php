<?php

namespace App\Modules\BaseModules\v1\DayBook\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\DayBook\Facades\DayBookFacade;
use App\Modules\BaseModules\v1\DayBook\Requests\DayBookRequest;
use App\Modules\BaseModules\v1\DayBook\Resources\DayBookResource;
use App\Modules\TransactionModules\v1\Voucher\Resources\VoucherCollection;
use App\Traits\ApiResponseTrait;

class DayBookController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = DayBookFacade::getAll();

        return new VoucherCollection($data);
    }

    public function dayBooksSelf(): SuccessCollection
    {
        $data = DayBookFacade::dayBooksSelf();

        return new VoucherCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = DayBookFacade::getById($id);

        return new DayBookResource($data);
    }

    public function store(DayBookRequest $request): SuccessResource
    {
        $data = DayBookFacade::store($request->validated());

        return new DayBookResource($data, $messages = 'DayBook created successfully');
    }

    public function update(DayBookRequest $request, string $id): SuccessResource
    {
        $data = DayBookFacade::update($request->validated(), $id);

        return new DayBookResource($data, $messages = 'DayBook updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = DayBookFacade::delete($id);

        return new SuccessResource(null, $result ? 'DayBook deleted successfully' : 'DayBook not found', $result ? 200 : 404);
    }
}
