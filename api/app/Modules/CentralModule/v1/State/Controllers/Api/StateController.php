<?php

namespace App\Modules\CentralModule\v1\State\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\State\Facades\StateFacade;
use App\Modules\CentralModule\v1\State\Requests\StateRequest;
use App\Modules\CentralModule\v1\State\Resources\StateCollection;
use App\Modules\CentralModule\v1\State\Resources\StateResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class StateController extends Controller
{
    use ApiResponseTrait;

    public function index(): JsonResponse
    {
        $data = StateFacade::getAll();

        // dd($data->toArray());
        return (new StateCollection($data))->response();
    }

    public function show(string $id): SuccessResource
    {
        $data = StateFacade::getById($id);

        return new StateResource($data, $messages = 'State retrieved successfully');

    }

    public function store(StateRequest $request): SuccessResource
    {
        $data = StateFacade::store($request->validated());

        return new StateResource($data, $messages = 'State created successfully');

    }

    public function update(StateRequest $request, string $id): SuccessResource
    {
        $data = StateFacade::update($request->validated(), $id);

        return new StateResource($data, $messages = 'State updated successfully');

    }

    public function destroy(string $id): SuccessResource
    {
        $result = StateFacade::delete($id);

        return new SuccessResource(null, $result ? 'State deleted successfully' : 'State not found', $result ? 200 : 404);
    }
}
