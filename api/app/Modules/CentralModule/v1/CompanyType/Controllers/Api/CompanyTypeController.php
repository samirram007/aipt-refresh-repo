<?php

namespace App\Modules\CentralModule\v1\CompanyType\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\CompanyType\Facades\CompanyTypeFacade;
use App\Modules\CentralModule\v1\CompanyType\Requests\CompanyTypeRequest;
use App\Modules\CentralModule\v1\CompanyType\Resources\CompanyTypeCollection;
use App\Modules\CentralModule\v1\CompanyType\Resources\CompanyTypeResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class CompanyTypeController extends Controller
{
    use ApiResponseTrait;

    public function index(): JsonResponse
    {
        $data = CompanyTypeFacade::getAll();

        return (new CompanyTypeCollection($data))->response();
    }

    public function show(string $id): JsonResponse
    {
        $data = CompanyTypeFacade::getById($id);

        return $this->resourceResponse(
            new CompanyTypeResource($data),
            'CompanyType retrieved successfully'
        );
    }

    public function store(CompanyTypeRequest $request): JsonResponse
    {
        $data = CompanyTypeFacade::store($request->validated());

        return $this->resourceResponse(
            new CompanyTypeResource($data),
            'CompanyType created successfully',
            201
        );
    }

    public function update(CompanyTypeRequest $request, string $id): JsonResponse
    {
        $data = CompanyTypeFacade::update($request->validated(), $id);

        return $this->resourceResponse(
            new CompanyTypeResource($data),
            'CompanyType updated successfully'
        );
    }

    public function destroy(string $id): SuccessResource
    {
        $result = CompanyTypeFacade::delete($id);

        return new SuccessResource(null, $result ? 'CompanyType deleted successfully' : 'CompanyType not found', $result ? 200 : 404);
    }
}
