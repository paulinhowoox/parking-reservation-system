<?php

use App\Exceptions\InvalidReservationTimeException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {

        // 🔥 validação
        $exceptions->render(function (ValidationException $e, $request) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        });

        // 🔥 sua exception custom
        $exceptions->render(function (InvalidReservationTimeException $e, $request) {
            return response()->json([
                'success' => false,
                'message' => app()->isProduction()
                    ? 'Internal server error'
                    : $e->getMessage(),
            ], 422);
        });

        // 🔥 fallback
        $exceptions->render(function (Throwable $e, $request) {
            return response()->json([
                'success' => false,
                'message' => app()->isProduction()
                    ? 'Internal server error'
                    : $e->getMessage(),
            ], 500);
        });
    })->create();
