<?php

namespace App\Http\Middleware;

use App\Services\ActivityLogger;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequestLoggingMiddleware
{
    protected array $skipPrefixes = [
        'assets/', 'storage/', 'favicon.ico', 'robots.txt',
        '_debugbar', '_ignition', 'telescope',
    ];

    public function handle(Request $request, Closure $next): Response
//    {
//        // تخطّي المسارات الثابتة
//        $path = ltrim($request->path(), '/');
//        foreach ($this->skipPrefixes as $p) {
//            if (str_starts_with($path, $p)) {
//                return $next($request);
//            }
//        }
//
//        $start = hrtime(true);
//        $response = $next($request);
//        $latency = (int) round((hrtime(true) - $start) / 1_000_000); // ms
    {
        $start = microtime(true);
        $response = $next($request);

        // تجاهل أصول الستاتيك/الصور لتقليل الضوضاء (اختياري)
        if ($request->is('assets/*') || $request->is('storage/*')) {
            return $response;
        }
        ActivityLogger::fromRequest($request, $response, [
            'latency_ms' => (int)((microtime(true) - $start) * 1000),
            'action'     => 'request',
            'properties' => [
                'query' => $request->query(),
                // لا تسجّل كل الـ body لتجنّب كلمات السر. أضف مفاتيح آمنة فقط لو حابب.
            ],
        ]);

        return $response;
    }
}
