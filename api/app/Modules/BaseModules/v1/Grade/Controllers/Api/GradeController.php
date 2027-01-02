<?php

namespace App\Modules\BaseModules\v1\Grade\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Grade\Facades\GradeFacade;
use App\Modules\BaseModules\v1\Grade\Requests\GradeRequest;
use App\Modules\BaseModules\v1\Grade\Resources\GradeCollection;
use App\Modules\BaseModules\v1\Grade\Resources\GradeResource;
use App\Traits\ApiResponseTrait;

class GradeController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = GradeFacade::getAll();

        return new GradeCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = GradeFacade::getById($id);

        return new GradeResource($data);
    }

    public function store(GradeRequest $request): SuccessResource
    {
        $data = GradeFacade::store($request->validated());

        return new GradeResource($data, $messages = 'Grade created successfully');
    }

    public function update(GradeRequest $request, string $id): SuccessResource
    {
        $data = GradeFacade::update($request->validated(), $id);

        return new GradeResource($data, $messages = 'Grade updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = GradeFacade::delete($id);

        return new SuccessResource(null, $result ? 'Grade deleted successfully' : 'Grade not found', $result ? 200 : 404);
    }
}
