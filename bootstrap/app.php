<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Configuration\Exceptions;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;
// ✅ import middleware class
use App\Http\Middleware\EnsureActiveProfile;
use App\Http\Middleware\RequestLoggingMiddleware;
use Illuminate\Console\Scheduling\Schedule;



return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Sanctum (لـ SPA لاحقًا)
        $middleware->appendToGroup('api', [
            EnsureFrontendRequestsAreStateful::class,
        ]);

        // ✅ register alias: active => EnsureActiveProfile
        $middleware->alias([
            'reqlog' => RequestLoggingMiddleware::class,
            'active' => EnsureActiveProfile::class,
        ]);
        // فعّل على web & api
        $middleware->appendToGroup('web', ['reqlog']);
        $middleware->appendToGroup('api', ['reqlog']);
        $middleware->append(RequestLoggingMiddleware::class); // يطبّق على الويب والـ API

    })

    ->withSchedule(function (Schedule $schedule) {
        $schedule->command('logs:archive-old --days=30')->dailyAt('02:00');
    })



    ->withExceptions(function (Exceptions $exceptions) {
        // Kill the fancy highlighter in local; show plain HTML
//        $exceptions->render(function (Throwable $e, $request) {
//            if (app()->environment('local')) {
//                $msg   = e($e->getMessage());
//                $file  = e($e->getFile().':'.$e->getLine());
//                $trace = e($e->getTraceAsString());
//                return response(
//                    "<h2 style='font-family:monospace'>Exception</h2>
//                 <pre style='white-space:pre-wrap;font-family:monospace;background:#f8f9fa;border:1px solid #ddd;border-radius:6px;padding:12px'>$msg\n\n$file\n\n$trace</pre>",
//                    500
//                );
//            }
//        });
    })->create();
