<?php

use DevRavik\LaravelLicensing\Exceptions\LicenseManagerException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (LicenseManagerException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'license_error',
                    'message' => $e->getMessage(),
                ], $e->getStatusCode());
            }

            return redirect()
                ->route('licenses.index')
                ->with('error', $e->getMessage());
        });
    })->create();
