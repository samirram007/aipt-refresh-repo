<?php

namespace App\Modules\TenantModules\v1\Agent\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\Agent\Contracts\AgentServiceInterface;
use App\Modules\TenantModules\v1\Agent\Requests\AgentRequest;
use App\Modules\TenantModules\v1\Agent\Resources\AgentCollection;
use App\Modules\TenantModules\v1\Agent\Resources\AgentResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class AgentController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected AgentServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new AgentCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new AgentResource($data);
    }

    public function store(AgentRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new AgentResource($data, $messages = 'Agent created successfully');
    }

    public function update(AgentRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new AgentResource($data, $messages = 'Agent updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'Agent deleted successfully' : 'Agent not found',
        ]);
    }
}
