<?php

namespace App\Http\Middleware;

use App\Support\AuditContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditContextMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $context = AuditContext::fromRequest($request);

        if (! $request->isMethodSafe() && $context->userId === '') {
            abort(401, 'Authenticated user is required for this operation.');
        }

        $request->attributes->set('audit_context', $context);

        return $next($request);
    }
}
