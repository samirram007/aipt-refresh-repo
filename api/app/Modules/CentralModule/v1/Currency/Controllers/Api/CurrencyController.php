<?php

namespace App\Modules\CentralModule\v1\Currency\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\Currency\Contracts\CurrencyServiceInterface;
use App\Modules\CentralModule\v1\Currency\Requests\CurrencyRequest;
use App\Modules\CentralModule\v1\Currency\Resources\CurrencyCollection;
use App\Modules\CentralModule\v1\Currency\Resources\CurrencyResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class CurrencyController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected CurrencyServiceInterface $service) {}

    public function index(): JsonResponse
    {
        $data = $this->service->getAll();

        return (new CurrencyCollection($data))->response();
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new CurrencyResource($data, $messages = 'Currency retrieved successfully');

    }

    public function store(CurrencyRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new CurrencyResource($data, $messages = 'Currency created successfully');

    }

    public function update(CurrencyRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new CurrencyResource($data, $messages = 'Currency updated successfully');

    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'Currency deleted successfully' : 'Currency not found',
        ]);

    }
}
