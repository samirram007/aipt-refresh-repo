<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class DocsController extends Controller
{
    /**
     * Serve the Swagger UI documentation page at /api/docs.
     */
    public function ui(Request $request)
    {
        $specUrl = url('/api/docs/openapi.json');

        $html = <<<HTML
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>AIPT API Documentation</title>
  <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5/swagger-ui.css" />
  <style>
    body { margin: 0; background: #fafafa; }
    .topbar { display: none; }
  </style>
</head>
<body>
  <div id="swagger-ui"></div>
  <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-bundle.js"></script>
  <script>
    window.onload = function () {
      window.ui = SwaggerUIBundle({
        url: "{$specUrl}",
        dom_id: "#swagger-ui",
        deepLinking: true,
        persistAuthorization: true,
        displayRequestDuration: true
      });
    };
  </script>
</body>
</html>
HTML;

        return response($html, 200)->header('Content-Type', 'text/html; charset=utf-8');
    }

    /**
     * Generate an OpenAPI 3.0 document from all registered /api/v1 routes.
     */
    public function spec(Request $request)
    {
        $paths = [];

        foreach (Route::getRoutes() as $route) {
            $uri = $route->uri();

            if (! str_starts_with($uri, 'api/v1/')) {
                continue;
            }

            $methods = array_values(array_filter($route->methods(), fn ($m) => $m !== 'HEAD' && $m !== 'OPTIONS'));
            $openApiUri = '/'.$uri;
            $tags = $this->tagsForUri($uri);
            $action = $route->getActionName();

            foreach ($methods as $method) {
                $operation = [
                    'tags' => $tags,
                    'summary' => $this->summaryFor($method, $uri),
                    'operationId' => $this->operationId($method, $uri, $action),
                    'parameters' => $this->parametersFor($uri),
                    'responses' => [
                        '200' => ['description' => 'Successful response'],
                        '401' => ['description' => 'Unauthenticated'],
                        '403' => ['description' => 'Forbidden'],
                        '404' => ['description' => 'Not found'],
                        '422' => ['description' => 'Validation error'],
                    ],
                ];

                if (in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
                    $operation['requestBody'] = [
                        'required' => false,
                        'content' => [
                            'application/json' => [
                                'schema' => ['type' => 'object'],
                            ],
                        ],
                    ];
                }

                if (! str_contains($uri, 'api/v1/auth/login') && ! str_contains($uri, 'api/v1/auth/register')) {
                    $operation['security'] = [['bearerAuth' => []]];
                }

                $paths[$openApiUri][strtolower($method)] = $operation;
            }
        }

        ksort($paths);

        $spec = [
            'openapi' => '3.0.3',
            'info' => [
                'title' => 'AIPT CRM–ERP API',
                'version' => '1.0.0',
                'description' => 'API documentation for the AIPT CRM–ERP platform. All routes are versioned under /api/v1.',
            ],
            'servers' => [
                ['url' => rtrim(url('/'), '/')],
            ],
            'components' => [
                'securitySchemes' => [
                    'bearerAuth' => [
                        'type' => 'http',
                        'scheme' => 'bearer',
                        'bearerFormat' => 'JWT',
                    ],
                ],
            ],
            'tags' => [
                ['name' => 'Auth', 'description' => 'Authentication'],
                ['name' => 'CRM', 'description' => 'Customer relationship management'],
                ['name' => 'Integrations', 'description' => 'ERP integration contracts and webhooks'],
                ['name' => 'Platform', 'description' => 'Tenant, company and platform services'],
                ['name' => 'Accounting', 'description' => 'Accounting and invoicing'],
                ['name' => 'ERP Modules', 'description' => 'Ported ERP modules'],
            ],
            'paths' => $paths,
        ];

        return response()->json($spec);
    }

    private function tagsForUri(string $uri): array
    {
        $parts = explode('/', $uri);
        $afterVersion = $parts[3] ?? 'general';

        return match ($afterVersion) {
            'auth' => ['Auth'],
            'crm' => ['CRM'],
            'integrations' => ['Integrations'],
            'platform' => ['Platform'],
            'accounting' => ['Accounting'],
            default => ['ERP Modules'],
        };
    }

    private function summaryFor(string $method, string $uri): string
    {
        $last = basename($uri);

        return match ($method) {
            'GET' => 'List or fetch '.$last,
            'POST' => 'Create or execute '.$last,
            'PUT', 'PATCH' => 'Update '.$last,
            'DELETE' => 'Delete '.$last,
            default => ucfirst(strtolower($method)).' '.$last,
        };
    }

    private function operationId(string $method, string $uri, string $action): string
    {
        $base = preg_replace('/[^a-zA-Z0-9]+/', '_', trim($method.'_'.$uri, '_'));

        return strtolower($base).'_'.substr(md5($action), 0, 6);
    }

    private function parametersFor(string $uri): array
    {
        preg_match_all('/\{([^}]+)\}/', $uri, $matches);

        return array_map(fn ($name) => [
            'name' => $name,
            'in' => 'path',
            'required' => true,
            'schema' => ['type' => 'string'],
        ], $matches[1]);
    }
}
