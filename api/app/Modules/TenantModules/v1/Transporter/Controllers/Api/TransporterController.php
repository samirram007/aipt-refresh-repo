<?php

namespace App\Modules\TenantModules\v1\Transporter\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\Transporter\Contracts\TransporterServiceInterface;
use App\Modules\TenantModules\v1\Transporter\Requests\TransporterRequest;
use App\Modules\TenantModules\v1\Transporter\Resources\TransporterCollection;
use App\Modules\TenantModules\v1\Transporter\Resources\TransporterResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class TransporterController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected TransporterServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new TransporterCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new TransporterResource($data);
    }

    public function store(TransporterRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new TransporterResource($data, $messages = 'Transporter created successfully');
    }

    public function update(TransporterRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new TransporterResource($data, $messages = 'Transporter updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'Transporter deleted successfully' : 'Transporter not found',
        ]);
    }
}
