<?php

namespace App\Modules\BaseModules\v1\Shift\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Shift\Facades\ShiftFacade;
use App\Modules\BaseModules\v1\Shift\Requests\ShiftRequest;
use App\Modules\BaseModules\v1\Shift\Resources\ShiftCollection;
use App\Modules\BaseModules\v1\Shift\Resources\ShiftResource;
use App\Traits\ApiResponseTrait;

class ShiftController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = ShiftFacade::getAll();

        return new ShiftCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = ShiftFacade::getById($id);

        return new ShiftResource($data);
    }

    public function store(ShiftRequest $request): SuccessResource
    {
        $data = ShiftFacade::store($request->validated());

        return new ShiftResource($data, $messages = 'Shift created successfully');
    }

    public function update(ShiftRequest $request, string $id): SuccessResource
    {
        $data = ShiftFacade::update($request->validated(), $id);

        return new ShiftResource($data, $messages = 'Shift updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = ShiftFacade::delete($id);

        return new SuccessResource(null, $result ? 'Shift deleted successfully' : 'Shift not found', $result ? 200 : 404);
    }
}
