<?php

namespace App\Modules\BaseModules\v1\VoucherClassification\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\VoucherClassification\Facades\VoucherClassificationFacade;
use App\Modules\BaseModules\v1\VoucherClassification\Facades\VoucherClassificationLedgerFacade;
use App\Modules\BaseModules\v1\VoucherClassification\Requests\VoucherClassificationRequest;
use App\Modules\BaseModules\v1\VoucherClassification\Resources\VoucherClassificationCollection;
use App\Modules\BaseModules\v1\VoucherClassification\Resources\VoucherClassificationResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class VoucherClassificationController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = VoucherClassificationFacade::getAll();

        return new VoucherClassificationCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = VoucherClassificationFacade::getById($id);

        return new VoucherClassificationResource($data);
    }

    public function store(VoucherClassificationRequest $request): SuccessResource
    {
        $data = VoucherClassificationFacade::store($request->validated());

        return new VoucherClassificationResource($data, $messages = 'VoucherClassification created successfully');
    }

    public function update(VoucherClassificationRequest $request, string $id): SuccessResource
    {
        $data = VoucherClassificationFacade::update($request->validated(), $id);

        return new VoucherClassificationResource($data, $messages = 'VoucherClassification updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = VoucherClassificationFacade::delete($id);

        return new SuccessResource(null, $result ? 'VoucherClassification deleted successfully' : 'VoucherClassification not found', $result ? 200 : 404);
    }

    public function ledgers(string $id, Request $request): SuccessResource
    {
        $targetField = (string) $request->query('targetField', 'PARTY_LEDGER');
        $rows = VoucherClassificationLedgerFacade::ledgers($id, $targetField);

        return new SuccessResource($rows, 'Ledgers retrieved successfully');
    }
}
