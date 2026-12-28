<?php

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
    ->withMiddleware(function (Middleware $middleware) {
        // [Modul 5 - Middleware Alias RBAC]
        // Mendaftarkan alias 'role' agar bisa dipanggil di routes/api.php seperti ->middleware('role:creator')
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // [Modul 5 - JSON Error Rendering]
        // Memastikan seluruh error pada route /api/* (401 Unauthenticated, 422 Validation, dll.) selalu berbentuk JSON
        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e) {
            return $request->is('api/*') || $request->expectsJson();
        });

        // [Modul 4 - Penanganan Error 404 untuk REST API]
        // Mengembalikan format JSON bersih saat data tidak ditemukan (findOrFail)
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Data tidak ditemukan.'
                ], 404);
            }
        });
    })->create();
