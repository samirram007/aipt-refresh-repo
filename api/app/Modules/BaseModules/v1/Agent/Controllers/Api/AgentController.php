<?php

namespace App\Modules\BaseModules\v1\Agent\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Agent\Facades\AgentFacade;
use App\Modules\BaseModules\v1\Agent\Requests\AgentRequest;
use App\Modules\BaseModules\v1\Agent\Resources\AgentCollection;
use App\Modules\BaseModules\v1\Agent\Resources\AgentResource;
use App\Traits\ApiResponseTrait;

class AgentController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = AgentFacade::getAll();

        return new AgentCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = AgentFacade::getById($id);

        return new AgentResource($data);
    }

    public function store(AgentRequest $request): SuccessResource
    {
        $data = AgentFacade::store($request->validated());

        return new AgentResource($data, $messages = 'Agent created successfully');
    }

    public function update(AgentRequest $request, string $id): SuccessResource
    {
        $data = AgentFacade::update($request->validated(), $id);

        return new AgentResource($data, $messages = 'Agent updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = AgentFacade::delete($id);

        return new SuccessResource(null, $result ? 'Agent deleted successfully' : 'Agent not found', $result ? 200 : 404);
    }
}
