<?php

namespace App\Modules\BaseModules\v1\StockItemSerial\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\StockItemSerial\Facades\StockItemSerialFacade;
use App\Modules\BaseModules\v1\StockItemSerial\Requests\StockItemSerialRequest;
use App\Modules\BaseModules\v1\StockItemSerial\Resources\StockItemSerialCollection;
use App\Modules\BaseModules\v1\StockItemSerial\Resources\StockItemSerialResource;
use App\Traits\ApiResponseTrait;

class StockItemSerialController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = StockItemSerialFacade::getAll();

        return new StockItemSerialCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = StockItemSerialFacade::getById($id);

        return new StockItemSerialResource($data);
    }

    public function store(StockItemSerialRequest $request): SuccessResource
    {
        $data = StockItemSerialFacade::store($request->validated());

        return new StockItemSerialResource($data, $messages = 'StockItemSerial created successfully');
    }

    public function update(StockItemSerialRequest $request, string $id): SuccessResource
    {
        $data = StockItemSerialFacade::update($request->validated(), $id);

        return new StockItemSerialResource($data, $messages = 'StockItemSerial updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = StockItemSerialFacade::delete($id);

        return new SuccessResource(null, $result ? 'StockItemSerial deleted successfully' : 'StockItemSerial not found', $result ? 200 : 404);
    }
}
