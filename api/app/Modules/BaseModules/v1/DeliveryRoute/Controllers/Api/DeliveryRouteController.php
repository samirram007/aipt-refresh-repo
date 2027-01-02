<?php

namespace App\Modules\BaseModules\v1\DeliveryRoute\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\DeliveryRoute\Facades\DeliveryRouteFacade;
use App\Modules\BaseModules\v1\DeliveryRoute\Requests\DeliveryRouteRequest;
use App\Modules\BaseModules\v1\DeliveryRoute\Resources\DeliveryRouteCollection;
use App\Modules\BaseModules\v1\DeliveryRoute\Resources\DeliveryRouteResource;
use App\Traits\ApiResponseTrait;

class DeliveryRouteController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = DeliveryRouteFacade::getAll();

        return new DeliveryRouteCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = DeliveryRouteFacade::getById($id);

        return new DeliveryRouteResource($data);
    }

    public function store(DeliveryRouteRequest $request): SuccessResource
    {
        $data = DeliveryRouteFacade::store($request->validated());

        return new DeliveryRouteResource($data, $messages = 'DeliveryRoute created successfully');
    }

    public function update(DeliveryRouteRequest $request, string $id): SuccessResource
    {
        $data = DeliveryRouteFacade::update($request->validated(), $id);

        return new DeliveryRouteResource($data, $messages = 'DeliveryRoute updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = DeliveryRouteFacade::delete($id);

        return new SuccessResource(null, $result ? 'DeliveryRoute deleted successfully' : 'DeliveryRoute not found', $result ? 200 : 404);
    }
}
