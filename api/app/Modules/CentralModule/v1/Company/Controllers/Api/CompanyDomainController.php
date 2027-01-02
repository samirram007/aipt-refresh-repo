<?php

namespace App\Modules\CentralModule\v1\Company\Controllers\Api;

use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\Company\Facades\CompanyDomainFacade;
use App\Modules\CentralModule\v1\Company\Facades\CompanyFacade;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CompanyDomainController extends Controller
{
    public function index(Request $request, string $company): SuccessResource
    {
        [, $companyModel] = $this->resolve($request, $company);

        return new SuccessResource(CompanyDomainFacade::companyDomainsPayload($companyModel), 'Company domains fetched successfully', 200);
    }

    public function store(Request $request, string $company): SuccessResource
    {
        [$tenant, $companyModel] = $this->resolve($request, $company);

        $data = $request->validate([
            'domain' => ['required', 'string', 'max:253'],
        ]);

        $domain = CompanyDomainFacade::validateCompanyDomain($tenant, $data['domain'], $companyModel->id);
        $companyModel->domain = $domain;
        $companyModel->save();

        return new SuccessResource(CompanyDomainFacade::companyDomainsPayload($companyModel), 'Company domain saved successfully', 201);
    }

    public function destroy(Request $request, string $company, string $domain): SuccessResource
    {
        [, $companyModel] = $this->resolve($request, $company);

        if ((string) $domain !== (string) $companyModel->id && $companyModel->domain !== $domain) {
            abort(404, 'Company domain not found.');
        }

        $companyModel->domain = null;
        $companyModel->save();

        return new SuccessResource([], 'Company domain removed successfully', 200);
    }

    /**
     * @return array{0: Company, 1: Company}
     */
    private function resolve(Request $request, string $companyId): array
    {
        $context = TenantContext::fromRequest($request);
        $tenant = CompanyFacade::resolveTenant($context->tenantId);

        if (! $tenant) {
            abort(404, 'Company not found.');
        }

        $company = CompanyFacade::findForTenant($context->tenantId, $companyId);

        return [$tenant, $company];
    }
}
