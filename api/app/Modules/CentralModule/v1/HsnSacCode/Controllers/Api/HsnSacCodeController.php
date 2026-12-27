<?php

namespace App\Modules\CentralModule\v1\HsnSacCode\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\HsnSacCode\Contracts\HsnSacCodeServiceInterface;
use App\Modules\CentralModule\v1\HsnSacCode\Requests\HsnSacCodeRequest;
use App\Modules\CentralModule\v1\HsnSacCode\Resources\HsnSacCodeCollection;
use App\Modules\CentralModule\v1\HsnSacCode\Resources\HsnSacCodeResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class HsnSacCodeController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected HsnSacCodeServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new HsnSacCodeCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new HsnSacCodeResource($data);
    }

    public function store(HsnSacCodeRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new HsnSacCodeResource($data, $messages = 'HsnSacCode created successfully');
    }

    public function update(HsnSacCodeRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new HsnSacCodeResource($data, $messages = 'HsnSacCode updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'HsnSacCode deleted successfully' : 'HsnSacCode not found',
        ]);
    }
}
