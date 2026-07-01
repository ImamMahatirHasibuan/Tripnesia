<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Pasang SecurityHeaders ke semua web request sebagai lapisan paling luar
        $middleware->web(append: [
            \App\Http\Middleware\SecurityHeaders::class,
        ]);

        // Kecualikan endpoint webhook Midtrans dari CSRF verification.
        // Webhook ini dipanggil oleh server Midtrans (server-to-server), bukan browser user,
        // sehingga tidak akan pernah punya CSRF token yang valid.
        // Keamanannya dijamin oleh signature verification di PaymentController.
        $middleware->validateCsrfTokens(except: [
            '/payment/notification',
        ]);

        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);

        // Force HTTPS scheme untuk semua generated URL ketika di production,
        // penting agar redirect Midtrans dan link di email tidak balik ke http://.
        if (getenv('APP_ENV') === 'production') {
            URL::forceScheme('https');
        }
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Log semua exception yang tidak tertangani dengan konteks tambahan,
        // supaya investigasi masalah production lebih mudah.
        $exceptions->reportable(function (\Throwable $e) {
            if (app()->bound('sentry') && getenv('APP_ENV') === 'production') {
                app('sentry')->captureException($e);
            }
        });

        // Pastikan custom error views (404/403/419/500/503) terpakai
        // bahkan di local jika APP_DEBUG dimatikan untuk testing.
        $exceptions->respond(function (\Symfony\Component\HttpFoundation\Response $response, \Throwable $e, \Illuminate\Http\Request $request) {
            if (!$request->expectsJson() && in_array($response->getStatusCode(), [404, 403, 419, 500, 503])) {
                if (view()->exists('errors.' . $response->getStatusCode())) {
                    return response()->view('errors.' . $response->getStatusCode(), [], $response->getStatusCode());
                }
            }
            return $response;
        });
    })->create();
