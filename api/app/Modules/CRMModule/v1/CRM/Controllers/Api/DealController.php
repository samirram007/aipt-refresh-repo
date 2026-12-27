<?php

namespace App\Modules\CRMModule\v1\CRM\Controllers\Api;

use App\Modules\CRMModule\v1\CRM\DTOs\DealDTO;
use App\Modules\CRMModule\v1\CRM\Services\CRMService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DealController extends Controller
{
    protected $service;

    public function __construct(CRMService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $organizationId = $request->user()->company_id;
        $filters = [];
        if ($request->has('stage')) {
            $filters['stage'] = $request->stage;
        }

        return $this->service->getDeals($organizationId, $filters);
    }

    public function store(Request $request)
    {
        $dto = new DealDTO($request->only(
            'title', 'contact_id', 'value', 'stage', 'expected_close_date',
            'description', 'assigned_to'
        ));

        return $this->service->createDeal($dto);
    }

    public function show($id)
    {
        return request()->user()->deals()->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $dto = new DealDTO($request->only(
            'title', 'contact_id', 'value', 'stage', 'expected_close_date',
            'description', 'assigned_to'
        ));

        return $this->service->updateDeal($id, $dto);
    }

    public function destroy($id)
    {
        return $this->service->deleteDeal($id) ? ['message' => 'Deal deleted'] : ['error' => 'Failed to delete'];
    }
}
