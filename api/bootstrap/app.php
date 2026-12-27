<?php

use App\Http\Middleware\EnsureModuleEnabled;
use App\Http\Middleware\EnsurePlatformWriter;
use App\Http\Middleware\RequirePermission;
use App\Http\Middleware\ResolveContext;
use App\Http\Middleware\ResolveTenant;
use App\Http\Middleware\TenantAuth;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(ResolveTenant::class);
        $middleware->alias([
            'context' => ResolveContext::class,
            'permission' => RequirePermission::class,
            'module' => EnsureModuleEnabled::class,
            'jwt.cookies' => TenantAuth::class,
            'platform.writer' => EnsurePlatformWriter::class,
        ]);
        $middleware->throttleApi('60,1');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
