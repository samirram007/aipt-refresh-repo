<?php

namespace App\Modules\TenantModules\v1\Branch\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\Branch\Contracts\BranchServiceInterface;
use App\Modules\TenantModules\v1\Branch\Requests\BranchRequest;
use App\Modules\TenantModules\v1\Branch\Resources\BranchCollection;
use App\Modules\TenantModules\v1\Branch\Resources\BranchResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class BranchController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected BranchServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new BranchCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new BranchResource($data);
    }

    public function store(BranchRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new BranchResource($data, $messages = 'Branch created successfully');
    }

    public function update(BranchRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new BranchResource($data, $messages = 'Branch updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'Branch deleted successfully' : 'Branch not found',
        ]);
    }
}
