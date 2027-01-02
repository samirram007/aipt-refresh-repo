<?php

namespace App\Modules\BaseModules\v1\VoucherCategory\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\VoucherCategory\Facades\VoucherCategoryFacade;
use App\Modules\BaseModules\v1\VoucherCategory\Requests\VoucherCategoryRequest;
use App\Modules\BaseModules\v1\VoucherCategory\Resources\VoucherCategoryCollection;
use App\Modules\BaseModules\v1\VoucherCategory\Resources\VoucherCategoryResource;
use App\Traits\ApiResponseTrait;

class VoucherCategoryController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = VoucherCategoryFacade::getAll();

        return new VoucherCategoryCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = VoucherCategoryFacade::getById($id);

        return new VoucherCategoryResource($data);
    }

    public function store(VoucherCategoryRequest $request): SuccessResource
    {
        $data = VoucherCategoryFacade::store($request->validated());

        return new VoucherCategoryResource($data, $messages = 'VoucherCategory created successfully');
    }

    public function update(VoucherCategoryRequest $request, string $id): SuccessResource
    {
        $data = VoucherCategoryFacade::update($request->validated(), $id);

        return new VoucherCategoryResource($data, $messages = 'VoucherCategory updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = VoucherCategoryFacade::delete($id);

        return new SuccessResource(null, $result ? 'VoucherCategory deleted successfully' : 'VoucherCategory not found', $result ? 200 : 404);
    }
}
