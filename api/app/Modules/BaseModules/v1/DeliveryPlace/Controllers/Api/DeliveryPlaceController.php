<?php

namespace App\Modules\BaseModules\v1\DeliveryPlace\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\DeliveryPlace\Facades\DeliveryPlaceFacade;
use App\Modules\BaseModules\v1\DeliveryPlace\Requests\DeliveryPlaceRequest;
use App\Modules\BaseModules\v1\DeliveryPlace\Resources\DeliveryPlaceCollection;
use App\Modules\BaseModules\v1\DeliveryPlace\Resources\DeliveryPlaceResource;
use App\Traits\ApiResponseTrait;

class DeliveryPlaceController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = DeliveryPlaceFacade::getAll();

        return new DeliveryPlaceCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = DeliveryPlaceFacade::getById($id);

        return new DeliveryPlaceResource($data);
    }

    public function store(DeliveryPlaceRequest $request): SuccessResource
    {
        $data = DeliveryPlaceFacade::store($request->validated());

        return new DeliveryPlaceResource($data, $messages = 'DeliveryPlace created successfully');
    }

    public function update(DeliveryPlaceRequest $request, string $id): SuccessResource
    {
        $data = DeliveryPlaceFacade::update($request->validated(), $id);

        return new DeliveryPlaceResource($data, $messages = 'DeliveryPlace updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = DeliveryPlaceFacade::delete($id);

        return new SuccessResource(null, $result ? 'DeliveryPlace deleted successfully' : 'DeliveryPlace not found', $result ? 200 : 404);
    }
}
