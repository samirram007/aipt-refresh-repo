<?php

namespace App\Modules\TenantModules\v1\Grade\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\Grade\Contracts\GradeServiceInterface;
use App\Modules\TenantModules\v1\Grade\Requests\GradeRequest;
use App\Modules\TenantModules\v1\Grade\Resources\GradeCollection;
use App\Modules\TenantModules\v1\Grade\Resources\GradeResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class GradeController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected GradeServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new GradeCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new GradeResource($data);
    }

    public function store(GradeRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new GradeResource($data, $messages = 'Grade created successfully');
    }

    public function update(GradeRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new GradeResource($data, $messages = 'Grade updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'Grade deleted successfully' : 'Grade not found',
        ]);
    }
}
