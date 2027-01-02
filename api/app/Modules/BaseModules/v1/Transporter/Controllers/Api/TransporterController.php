<?php

namespace App\Modules\BaseModules\v1\Transporter\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Transporter\Facades\TransporterFacade;
use App\Modules\BaseModules\v1\Transporter\Requests\TransporterRequest;
use App\Modules\BaseModules\v1\Transporter\Resources\TransporterCollection;
use App\Modules\BaseModules\v1\Transporter\Resources\TransporterResource;
use App\Traits\ApiResponseTrait;

class TransporterController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = TransporterFacade::getAll();

        return new TransporterCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = TransporterFacade::getById($id);

        return new TransporterResource($data);
    }

    public function store(TransporterRequest $request): SuccessResource
    {
        $data = TransporterFacade::store($request->validated());

        return new TransporterResource($data, $messages = 'Transporter created successfully');
    }

    public function update(TransporterRequest $request, string $id): SuccessResource
    {
        $data = TransporterFacade::update($request->validated(), $id);

        return new TransporterResource($data, $messages = 'Transporter updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = TransporterFacade::delete($id);

        return new SuccessResource(null, $result ? 'Transporter deleted successfully' : 'Transporter not found', $result ? 200 : 404);
    }
}
