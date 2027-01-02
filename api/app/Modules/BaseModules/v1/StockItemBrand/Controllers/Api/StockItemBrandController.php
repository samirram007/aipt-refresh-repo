<?php

namespace App\Modules\BaseModules\v1\StockItemBrand\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\StockItemBrand\Facades\StockItemBrandFacade;
use App\Modules\BaseModules\v1\StockItemBrand\Requests\StockItemBrandRequest;
use App\Modules\BaseModules\v1\StockItemBrand\Resources\StockItemBrandCollection;
use App\Modules\BaseModules\v1\StockItemBrand\Resources\StockItemBrandResource;
use App\Traits\ApiResponseTrait;

class StockItemBrandController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = StockItemBrandFacade::getAll();

        return new StockItemBrandCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = StockItemBrandFacade::getById($id);

        return new StockItemBrandResource($data);
    }

    public function store(StockItemBrandRequest $request): SuccessResource
    {
        $data = StockItemBrandFacade::store($request->validated());

        return new StockItemBrandResource($data, $messages = 'StockItemBrand created successfully');
    }

    public function update(StockItemBrandRequest $request, string $id): SuccessResource
    {
        $data = StockItemBrandFacade::update($request->validated(), $id);

        return new StockItemBrandResource($data, $messages = 'StockItemBrand updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = StockItemBrandFacade::delete($id);

        return new SuccessResource(null, $result ? 'StockItemBrand deleted successfully' : 'StockItemBrand not found', $result ? 200 : 404);
    }
}
