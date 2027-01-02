<?php

namespace App\Modules\BaseModules\v1\CostCategory\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\CostCategory\Facades\CostCategoryFacade;
use App\Modules\BaseModules\v1\CostCategory\Requests\CostCategoryRequest;
use App\Modules\BaseModules\v1\CostCategory\Resources\CostCategoryCollection;
use App\Modules\BaseModules\v1\CostCategory\Resources\CostCategoryResource;
use App\Traits\ApiResponseTrait;

class CostCategoryController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = CostCategoryFacade::getAll();

        return new CostCategoryCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = CostCategoryFacade::getById($id);

        return new CostCategoryResource($data);
    }

    public function store(CostCategoryRequest $request): SuccessResource
    {
        $data = CostCategoryFacade::store($request->validated());

        return new CostCategoryResource($data, $messages = 'CostCategory created successfully');
    }

    public function update(CostCategoryRequest $request, string $id): SuccessResource
    {
        $data = CostCategoryFacade::update($request->validated(), $id);

        return new CostCategoryResource($data, $messages = 'CostCategory updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = CostCategoryFacade::delete($id);

        return new SuccessResource(null, $result ? 'CostCategory deleted successfully' : 'CostCategory not found', $result ? 200 : 404);
    }
}
