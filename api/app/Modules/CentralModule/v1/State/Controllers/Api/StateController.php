<?php

namespace App\Modules\CentralModule\v1\State\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\State\Contracts\StateServiceInterface;
use App\Modules\CentralModule\v1\State\Requests\StateRequest;
use App\Modules\CentralModule\v1\State\Resources\StateCollection;
use App\Modules\CentralModule\v1\State\Resources\StateResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class StateController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected StateServiceInterface $service) {}

    public function index(): JsonResponse
    {
        $data = $this->service->getAll();

        // dd($data->toArray());
        return (new StateCollection($data))->response();
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new StateResource($data, $messages = 'State retrieved successfully');

    }

    public function store(StateRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new StateResource($data, $messages = 'State created successfully');

    }

    public function update(StateRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new StateResource($data, $messages = 'State updated successfully');

    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'State deleted successfully' : 'State not found',
        ]);

    }
}
