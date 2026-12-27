<?php

namespace App\Http\Middleware;

use App\Support\PermissionRegistry;
use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequirePermission
{
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $context = TenantContext::fromRequest($request);

        foreach ($permissions as $permission) {
            if (! PermissionRegistry::allows($context->role, $permission)) {
                abort(403, "Missing permission: {$permission}");
            }
        }

        return $next($request);
    }
}
