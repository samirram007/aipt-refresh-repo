<?php

namespace App\Http\Middleware;

use App\Modules\BaseModules\v1\User\Models\User;
use App\Modules\CentralModule\v1\Company\Models\Company;
use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantTokenDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('api/*/login', 'api/*/register')) {
            return $next($request);
        }

        $token = $request->bearerToken() ?: $request->cookie('token');

        if (! $token) {
            return $next($request);
        }

        try {
            $payload = JWTAuth::setToken($token)->getPayload();
        } catch (\Throwable) {
            return $next($request);
        }

        if (
            $payload->get('scope') === 'platform'
            || $payload->get('user_type') === 'platform_user'
        ) {
            return $next($request);
        }

        $tokenDomain = strtolower(trim((string) ($payload->get('domain') ?? '')));
        $expectedDomain = $this->expectedDomain($request, $payload);

        if ($tokenDomain === '' || ($expectedDomain !== null && $tokenDomain !== $expectedDomain)) {
            return response()->json([
                'status' => false,
                'code' => 403,
                'message' => 'Token is not valid for this domain.',
            ], 403);
        }

        return $next($request);
    }

    private function expectedDomain(Request $request, $payload): ?string
    {
        $company = $this->resolveCompanyFromRequest($request);

        if ($company?->domain) {
            return strtolower((string) $company->domain);
        }

        $subject = $payload->get('sub');

        if ($subject) {
            $user = User::query()->find($subject);

            if ($user?->domain) {
                return strtolower((string) $user->domain);
            }
        }

        return null;
    }

    private function resolveCompanyFromRequest(Request $request): ?Company
    {
        $company = $request->attributes->get('tenant_company');

        if ($company instanceof Company) {
            return $company;
        }

        $domainHeader = strtolower(trim((string) $request->header('X-Tenant-Domain', '')));
        $candidates = array_values(array_unique(array_filter([
            $domainHeader,
            $this->withoutLocalDomain($domainHeader),
        ])));

        if ($candidates !== []) {
            $company = Company::query()
                ->whereIn('domain', $candidates)
                ->where('status', 'active')
                ->first();

            if ($company) {
                return $company;
            }
        }

        $slug = strtolower(trim((string) $request->header('X-Tenant-Slug', '')));

        if ($slug !== '') {
            return Company::query()
                ->where('status', 'active')
                ->where(function ($query) use ($slug) {
                    $query->where('slug', $slug)
                        ->orWhere('subdomain', $slug)
                        ->orWhere('domain', $slug);
                })
                ->first();
        }

        return null;
    }

    private function withoutLocalDomain(string $host): string
    {
        return (string) preg_replace('/\.localhost$/i', '', strtolower($host));
    }
}
