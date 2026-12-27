<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Central data (tenants, sub-companies, fiscal years, domains, modules and
 * platform users) may only change through a platform admin or developer.
 * Maintainers keep read-only access.
 */
class EnsurePlatformWriter
{
    public function handle(Request $request, Closure $next): Response
    {
        $actor = $request->user('platform');

        if ($actor === null) {
            abort(401, 'Platform authentication is required.');
        }

        if (! in_array((string) ($actor->role ?? 'admin'), ['admin', 'developer'], true)) {
            abort(403, 'Only a platform admin or developer can change central data.');
        }

        return $next($request);
    }
}
