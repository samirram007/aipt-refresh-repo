<?php

namespace App\Modules\TenantTransactional\v1\Salary\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantTransactional\v1\Salary\Contracts\SalaryServiceInterface;
use App\Modules\TenantTransactional\v1\Salary\Requests\SalaryRequest;
use App\Modules\TenantTransactional\v1\Salary\Resources\SalaryCollection;
use App\Modules\TenantTransactional\v1\Salary\Resources\SalaryResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class SalaryController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected SalaryServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new SalaryCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new SalaryResource($data);
    }

    public function store(SalaryRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new SalaryResource($data, $messages = 'Salary created successfully');
    }

    public function update(SalaryRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new SalaryResource($data, $messages = 'Salary updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'Salary deleted successfully' : 'Salary not found',
        ]);
    }
}
