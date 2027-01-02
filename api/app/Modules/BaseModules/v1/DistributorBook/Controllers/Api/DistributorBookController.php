<?php

namespace App\Modules\BaseModules\v1\DistributorBook\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\DistributorBook\Facades\DistributorBookFacade;
use App\Modules\BaseModules\v1\DistributorBook\Requests\DistributorBookRequest;
use App\Modules\BaseModules\v1\DistributorBook\Resources\DistributorBookCollection;
use App\Modules\BaseModules\v1\DistributorBook\Resources\DistributorBookResource;
use App\Modules\TransactionModules\v1\Voucher\Resources\VoucherCollection;
use App\Traits\ApiResponseTrait;

class DistributorBookController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = DistributorBookFacade::getAll();

        return new DistributorBookCollection($data);
    }

    public function show(string $id): SuccessCollection
    {
        $data = DistributorBookFacade::getById($id);

        return new VoucherCollection($data);
    }

    public function store(DistributorBookRequest $request): SuccessResource
    {
        $data = DistributorBookFacade::store($request->validated());

        return new DistributorBookResource($data, $messages = 'DistributorBook created successfully');
    }

    public function update(DistributorBookRequest $request, string $id): SuccessResource
    {
        $data = DistributorBookFacade::update($request->validated(), $id);

        return new DistributorBookResource($data, $messages = 'DistributorBook updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = DistributorBookFacade::delete($id);

        return new SuccessResource(null, $result ? 'DistributorBook deleted successfully' : 'DistributorBook not found', $result ? 200 : 404);
    }
}
