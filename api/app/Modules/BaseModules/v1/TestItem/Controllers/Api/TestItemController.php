<?php

namespace App\Modules\BaseModules\v1\TestItem\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\TestItem\Facades\TestItemFacade;
use App\Modules\BaseModules\v1\TestItem\Requests\TestItemRequest;
use App\Modules\BaseModules\v1\TestItem\Resources\TestItemCollection;
use App\Modules\BaseModules\v1\TestItem\Resources\TestItemResource;
use App\Traits\ApiResponseTrait;

class TestItemController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = TestItemFacade::getAll();

        return new TestItemCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = TestItemFacade::getById($id);

        return new TestItemResource($data);
    }

    public function store(TestItemRequest $request): SuccessResource
    {
        $data = TestItemFacade::store($request->validated());

        return new TestItemResource($data, $messages = 'TestItem created successfully');
    }

    public function update(TestItemRequest $request, string $id): SuccessResource
    {
        $data = TestItemFacade::update($request->validated(), $id);

        return new TestItemResource($data, $messages = 'TestItem updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = TestItemFacade::delete($id);

        return new SuccessResource(null, $result ? 'TestItem deleted successfully' : 'TestItem not found', $result ? 200 : 404);
    }
}
