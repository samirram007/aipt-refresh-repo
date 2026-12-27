<?php

namespace App\Modules\TenantModules\v1\FiscalYear\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\FiscalYear\Contracts\FiscalYearServiceInterface;
use App\Modules\TenantModules\v1\FiscalYear\Requests\FiscalYearRequest;
use App\Modules\TenantModules\v1\FiscalYear\Resources\FiscalYearCollection;
use App\Modules\TenantModules\v1\FiscalYear\Resources\FiscalYearResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class FiscalYearController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected FiscalYearServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();
        $resource = new FiscalYearCollection($data);

        // dd($resource);
        return $resource;
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new FiscalYearResource($data);
    }

    public function store(FiscalYearRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new FiscalYearResource($data, $messages = 'FiscalYear created successfully');
    }

    public function update(FiscalYearRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new FiscalYearResource($data, $messages = 'FiscalYear updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'FiscalYear deleted successfully' : 'FiscalYear not found',
        ]);
    }
}
