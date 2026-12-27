<?php

namespace App\Modules\TenantModules\v1\Holiday\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\Holiday\Contracts\HolidayServiceInterface;
use App\Modules\TenantModules\v1\Holiday\Requests\HolidayRequest;
use App\Modules\TenantModules\v1\Holiday\Resources\HolidayCollection;
use App\Modules\TenantModules\v1\Holiday\Resources\HolidayResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class HolidayController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected HolidayServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new HolidayCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new HolidayResource($data);
    }

    public function store(HolidayRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new HolidayResource($data, $messages = 'Holiday created successfully');
    }

    public function update(HolidayRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new HolidayResource($data, $messages = 'Holiday updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'Holiday deleted successfully' : 'Holiday not found',
        ]);
    }
}
