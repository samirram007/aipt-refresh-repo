<?php

namespace App\Modules\BaseModules\v1\StockGroup\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\StockGroup\Facades\StockGroupFacade;
use App\Modules\BaseModules\v1\StockGroup\Requests\StockGroupRequest;
use App\Modules\BaseModules\v1\StockGroup\Resources\StockGroupCollection;
use App\Modules\BaseModules\v1\StockGroup\Resources\StockGroupResource;
use App\Traits\ApiResponseTrait;

class StockGroupController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = StockGroupFacade::getAll();

        return new StockGroupCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = StockGroupFacade::getById($id);

        return new StockGroupResource($data);
    }

    public function store(StockGroupRequest $request): SuccessResource
    {
        $data = StockGroupFacade::store($request->validated());

        return new StockGroupResource($data, $messages = 'StockGroup created successfully');

    }

    public function update(StockGroupRequest $request, string $id): SuccessResource
    {
        $data = StockGroupFacade::update($request->validated(), $id);

        return new StockGroupResource($data, $messages = 'StockGroup updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = StockGroupFacade::delete($id);

        return new SuccessResource(null, $result ? 'StockGroup deleted successfully' : 'StockGroup not found', $result ? 200 : 404);
    }
}
