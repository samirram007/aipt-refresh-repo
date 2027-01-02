<?php

namespace App\Modules\BaseModules\v1\StockCategory\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\StockCategory\Facades\StockCategoryFacade;
use App\Modules\BaseModules\v1\StockCategory\Requests\StockCategoryRequest;
use App\Modules\BaseModules\v1\StockCategory\Resources\StockCategoryCollection;
use App\Modules\BaseModules\v1\StockCategory\Resources\StockCategoryResource;
use App\Traits\ApiResponseTrait;

class StockCategoryController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = StockCategoryFacade::getAll();

        return new StockCategoryCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = StockCategoryFacade::getById($id);

        return new StockCategoryResource($data);
    }

    public function store(StockCategoryRequest $request): SuccessResource
    {
        $data = StockCategoryFacade::store($request->validated());

        return new StockCategoryResource($data, $messages = 'StockCategory created successfully');
    }

    public function update(StockCategoryRequest $request, string $id): SuccessResource
    {
        $data = StockCategoryFacade::update($request->validated(), $id);

        return new StockCategoryResource($data, $messages = 'StockCategory updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = StockCategoryFacade::delete($id);

        return new SuccessResource(null, $result ? 'StockCategory deleted successfully' : 'StockCategory not found', $result ? 200 : 404);
    }
}
