<?php

namespace App\Modules\BaseModules\v1\DeliveryVehicle\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\DeliveryVehicle\Facades\DeliveryVehicleFacade;
use App\Modules\BaseModules\v1\DeliveryVehicle\Requests\DeliveryVehicleRequest;
use App\Modules\BaseModules\v1\DeliveryVehicle\Resources\DeliveryVehicleCollection;
use App\Modules\BaseModules\v1\DeliveryVehicle\Resources\DeliveryVehicleResource;
use App\Traits\ApiResponseTrait;

class DeliveryVehicleController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        // dd('called');
        $data = DeliveryVehicleFacade::getAll();

        return new DeliveryVehicleCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = DeliveryVehicleFacade::getById($id);

        return new DeliveryVehicleResource($data);
    }

    public function store(DeliveryVehicleRequest $request): SuccessResource
    {
        $data = DeliveryVehicleFacade::store($request->validated());

        return new DeliveryVehicleResource($data, $messages = 'DeliveryVehicle created successfully');
    }

    public function update(DeliveryVehicleRequest $request, string $id): SuccessResource
    {
        $data = DeliveryVehicleFacade::update($request->validated(), $id);

        return new DeliveryVehicleResource($data, $messages = 'DeliveryVehicle updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = DeliveryVehicleFacade::delete($id);

        return new SuccessResource(null, $result ? 'DeliveryVehicle deleted successfully' : 'DeliveryVehicle not found', $result ? 200 : 404);
    }
}
