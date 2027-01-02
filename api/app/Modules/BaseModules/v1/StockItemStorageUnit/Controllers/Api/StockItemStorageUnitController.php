<?php

namespace App\Modules\BaseModules\v1\StockItemStorageUnit\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\StockItemStorageUnit\Facades\StockItemStorageUnitFacade;
use App\Modules\BaseModules\v1\StockItemStorageUnit\Requests\StockItemStorageUnitRequest;
use App\Modules\BaseModules\v1\StockItemStorageUnit\Resources\StockItemStorageUnitCollection;
use App\Modules\BaseModules\v1\StockItemStorageUnit\Resources\StockItemStorageUnitResource;
use App\Traits\ApiResponseTrait;

class StockItemStorageUnitController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = StockItemStorageUnitFacade::getAll();

        return new StockItemStorageUnitCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = StockItemStorageUnitFacade::getById($id);

        return new StockItemStorageUnitResource($data);
    }

    public function store(StockItemStorageUnitRequest $request): SuccessResource
    {
        $data = StockItemStorageUnitFacade::store($request->validated());

        return new StockItemStorageUnitResource($data, $messages = 'StockItemStorageUnit created successfully');
    }

    public function update(StockItemStorageUnitRequest $request, string $id): SuccessResource
    {
        $data = StockItemStorageUnitFacade::update($request->validated(), $id);

        return new StockItemStorageUnitResource($data, $messages = 'StockItemStorageUnit updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = StockItemStorageUnitFacade::delete($id);

        return new SuccessResource(null, $result ? 'StockItemStorageUnit deleted successfully' : 'StockItemStorageUnit not found', $result ? 200 : 404);
    }
}
