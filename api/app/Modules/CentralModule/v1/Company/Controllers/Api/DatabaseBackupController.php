<?php

namespace App\Modules\CentralModule\v1\Company\Controllers\Api;

use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\Company\Facades\CompanyFacade;
use App\Services\Facades\DatabaseBackupFacade;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DatabaseBackupController extends Controller
{
    public function index(Request $request, string $company): SuccessCollection
    {
        $companyModel = $this->tenantCompany($request, $company);

        return new SuccessCollection(DatabaseBackupFacade::list($companyModel), 'Database backups fetched successfully', 200);
    }

    public function store(Request $request, string $company): SuccessResource
    {
        $companyModel = $this->tenantCompany($request, $company);
        $backup = DatabaseBackupFacade::create($companyModel);

        return new SuccessResource($backup, 'Database backup created successfully', 201);
    }

    public function restore(Request $request, string $company, string $backup): SuccessResource
    {
        $companyModel = $this->tenantCompany($request, $company);
        $result = DatabaseBackupFacade::restore($companyModel, $backup);

        return new SuccessResource($result, 'Database backup restored successfully', 200);
    }

    public function download(Request $request, string $company, string $backup): BinaryFileResponse
    {
        $companyModel = $this->tenantCompany($request, $company);
        $path = DatabaseBackupFacade::pathForDownload($companyModel, $backup);

        return response()->download($path, $backup.'.json', ['Content-Type' => 'application/json']);
    }

    public function currentIndex(Request $request): SuccessCollection
    {
        $companyModel = $this->currentCompany($request);

        return new SuccessCollection(DatabaseBackupFacade::list($companyModel), 'Database backups fetched successfully', 200);
    }

    public function currentStore(Request $request): SuccessResource
    {
        $companyModel = $this->currentCompany($request);
        $backup = DatabaseBackupFacade::create($companyModel);

        return new SuccessResource($backup, 'Database backup created successfully', 201);
    }

    public function currentRestore(Request $request, string $backup): SuccessResource
    {
        $companyModel = $this->currentCompany($request);
        $result = DatabaseBackupFacade::restore($companyModel, $backup);

        return new SuccessResource($result, 'Database backup restored successfully', 200);
    }

    public function currentDownload(Request $request, string $backup): BinaryFileResponse
    {
        $companyModel = $this->currentCompany($request);
        $path = DatabaseBackupFacade::pathForDownload($companyModel, $backup);

        return response()->download($path, $backup.'.json', ['Content-Type' => 'application/json']);
    }

    private function tenantCompany(Request $request, string $companyId): mixed
    {
        $context = TenantContext::fromRequest($request);

        return CompanyFacade::findForTenant($context->tenantId, $companyId);
    }

    private function currentCompany(Request $request): mixed
    {
        $context = TenantContext::fromRequest($request);

        if ($context->companyId) {
            $company = CompanyFacade::findById($context->companyId);

            if ($company) {
                return $company;
            }
        }

        return CompanyFacade::currentDatabaseCompany($context->tenantId);
    }
}
