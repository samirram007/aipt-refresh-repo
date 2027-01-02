<?php

use App\Http\Middleware\AuditContextMiddleware;
use App\Http\Middleware\EnsureModuleEnabled;
use App\Http\Middleware\EnsurePlatformWriter;
use App\Http\Middleware\EnsureTenantTokenDomain;
use App\Http\Middleware\RequirePermission;
use App\Http\Middleware\ResolveContext;
use App\Http\Middleware\ResolveTenant;
use App\Http\Middleware\TenantAuth;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append([ResolveTenant::class, EnsureTenantTokenDomain::class]);
        $middleware->alias([
            'context' => ResolveContext::class,
            'permission' => RequirePermission::class,
            'module' => EnsureModuleEnabled::class,
            'jwt.cookies' => TenantAuth::class,
            'audit.context' => AuditContextMiddleware::class,
            'platform.writer' => EnsurePlatformWriter::class,
        ]);
        $middleware->throttleApi('60,1');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $isApi = fn (Request $request) => $request->is('api/*') || $request->expectsJson();

        $exceptions->render(function (ValidationException $exception, Request $request) use ($isApi) {
            if (! $isApi($request)) {
                return null;
            }

            return response()->json([
                'status' => false,
                'code' => 422,
                'message' => $exception->getMessage() ?: 'The given data was invalid.',
                'errors' => $exception->errors(),
            ], 422);
        });

        $exceptions->render(function (AuthenticationException $exception, Request $request) use ($isApi) {
            if (! $isApi($request)) {
                return null;
            }

            return response()->json([
                'status' => false,
                'code' => 401,
                'message' => $exception->getMessage() ?: 'Unauthenticated.',
            ], 401);
        });

        $exceptions->render(function (AuthorizationException $exception, Request $request) use ($isApi) {
            if (! $isApi($request)) {
                return null;
            }

            return response()->json([
                'status' => false,
                'code' => 403,
                'message' => $exception->getMessage() ?: 'This action is unauthorized.',
            ], 403);
        });

        $exceptions->render(function (ModelNotFoundException $exception, Request $request) use ($isApi) {
            if (! $isApi($request)) {
                return null;
            }

            return response()->json([
                'status' => false,
                'code' => 404,
                'message' => 'Record not found.',
            ], 404);
        });

        $exceptions->render(function (MethodNotAllowedHttpException $exception, Request $request) use ($isApi) {
            if (! $isApi($request)) {
                return null;
            }

            return response()->json([
                'status' => false,
                'code' => 405,
                'message' => 'Method not allowed for this endpoint.',
            ], 405);
        });

        $exceptions->render(function (NotFoundHttpException $exception, Request $request) use ($isApi) {
            if (! $isApi($request)) {
                return null;
            }

            return response()->json([
                'status' => false,
                'code' => 404,
                'message' => $exception->getMessage() && $exception->getMessage() !== 'Not Found'
                    ? $exception->getMessage()
                    : 'Endpoint not found.',
            ], 404);
        });

        $exceptions->render(function (ThrottleRequestsException $exception, Request $request) use ($isApi) {
            if (! $isApi($request)) {
                return null;
            }

            return response()->json([
                'status' => false,
                'code' => 429,
                'message' => $exception->getMessage() ?: 'Too many requests.',
            ], 429);
        });

        $exceptions->render(function (HttpExceptionInterface $exception, Request $request) use ($isApi) {
            if (! $isApi($request)) {
                return null;
            }

            $status = $exception->getStatusCode();

            return response()->json([
                'status' => false,
                'code' => $status,
                'message' => $exception->getMessage() ?: 'Request failed.',
            ], $status);
        });

        $exceptions->render(function (Throwable $exception, Request $request) use ($isApi) {
            if (! $isApi($request)) {
                return null;
            }

            $status = 500;
            $message = config('app.debug')
                ? ($exception->getMessage() ?: 'Server error.')
                : 'Server error. Please try again later.';

            return response()->json([
                'status' => false,
                'code' => $status,
                'message' => $message,
            ], $status);
        });
    })->create();
