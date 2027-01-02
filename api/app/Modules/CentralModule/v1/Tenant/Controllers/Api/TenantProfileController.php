<?php

namespace App\Modules\CentralModule\v1\Tenant\Controllers\Api;

use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Auth\Facades\AuthFacade;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class TenantProfileController extends Controller
{
    public function updateDomain(Request $request): SuccessResource
    {
        $data = $request->validate([
            'domain' => ['required', 'string', 'max:255'],
        ]);

        $user = Auth::guard('jwt')->user();

        if (! $user) {
            abort(401, 'Unauthenticated.');
        }

        $domain = strtolower(trim((string) $data['domain']));

        if (AuthFacade::domainExists($domain, (string) $user->getKey())) {
            abort(422, 'The domain has already been taken.');
        }

        AuthFacade::updateDomain((string) $user->getKey(), $domain);
        $user->domain = $domain;

        return new SuccessResource(['domain' => $user->domain], 'Tenant domain saved.', 200);
    }
}
