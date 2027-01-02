<?php

namespace App\Modules\BaseModules\v1\StockUnit\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\StockUnit\Facades\StockUnitFacade;
use App\Modules\BaseModules\v1\StockUnit\Requests\StockUnitRequest;
use App\Modules\BaseModules\v1\StockUnit\Resources\StockUnitCollection;
use App\Modules\BaseModules\v1\StockUnit\Resources\StockUnitResource;
use App\Traits\ApiResponseTrait;

class StockUnitController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = StockUnitFacade::getAll();

        return new StockUnitCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = StockUnitFacade::getById($id);

        return new StockUnitResource($data);
    }

    public function store(StockUnitRequest $request): SuccessResource
    {
        $data = StockUnitFacade::store($request->validated());

        return new StockUnitResource($data, $messages = 'StockUnit created successfully');
    }

    public function update(StockUnitRequest $request, string $id): SuccessResource
    {
        $data = StockUnitFacade::update($request->validated(), $id);

        return new StockUnitResource($data, $messages = 'StockUnit updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = StockUnitFacade::delete($id);

        return new SuccessResource(null, $result ? 'StockUnit deleted successfully' : 'StockUnit not found', $result ? 200 : 404);
    }
}
