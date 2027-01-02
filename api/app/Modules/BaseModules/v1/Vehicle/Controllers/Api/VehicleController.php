<?php

namespace App\Modules\BaseModules\v1\Vehicle\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Vehicle\Facades\VehicleFacade;
use App\Modules\BaseModules\v1\Vehicle\Requests\VehicleRequest;
use App\Modules\BaseModules\v1\Vehicle\Resources\VehicleCollection;
use App\Modules\BaseModules\v1\Vehicle\Resources\VehicleResource;
use App\Traits\ApiResponseTrait;

class VehicleController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = VehicleFacade::getAll();

        return new VehicleCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = VehicleFacade::getById($id);

        return new VehicleResource($data);
    }

    public function store(VehicleRequest $request): SuccessResource
    {
        $data = VehicleFacade::store($request->validated());

        return new VehicleResource($data, $messages = 'Vehicle created successfully');
    }

    public function update(VehicleRequest $request, string $id): SuccessResource
    {
        $data = VehicleFacade::update($request->validated(), $id);

        return new VehicleResource($data, $messages = 'Vehicle updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = VehicleFacade::delete($id);

        return new SuccessResource(null, $result ? 'Vehicle deleted successfully' : 'Vehicle not found', $result ? 200 : 404);
    }
}
