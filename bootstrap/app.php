<?php

use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        // alias middleware otorisasi per role: ->middleware('role:admin')
        $middleware->alias(['role' => EnsureRole::class]);
        $middleware->appendToGroup('web', SecurityHeaders::class);
        // Mengizinkan dashboard Blade (cookie session) memanggil /api/v1/* melalui fetch()
        $middleware->statefulApi();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // ===== Format galat JSON konsisten untuk API: { success, message, [errors] } =====
        $isApi = fn (Request $request) => $request->is('api/*');

        $exceptions->render(function (ValidationException $e, Request $request) use ($isApi) {
            if ($isApi($request)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal.',
                    'errors' => $e->errors(),
                ], 422);
            }
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) use ($isApi) {
            if ($isApi($request)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak terautentikasi. Sertakan token Bearer yang valid.',
                ], 401);
            }
        });

        $exceptions->render(function (HttpExceptionInterface $e, Request $request) use ($isApi) {
            if ($isApi($request)) {
                $status = $e->getStatusCode();
                $message = match ($status) {
                    403 => 'Anda tidak memiliki hak akses untuk aksi ini.',
                    404 => 'Data atau endpoint tidak ditemukan.',
                    405 => 'Metode HTTP tidak diizinkan.',
                    429 => 'Terlalu banyak permintaan. Coba lagi nanti.',
                    default => $e->getMessage() ?: 'Terjadi kesalahan.',
                };

                return response()->json(['success' => false, 'message' => $message], $status);
            }
        });
    })->create();
