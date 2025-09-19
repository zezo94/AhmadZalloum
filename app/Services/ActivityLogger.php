<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ActivityLogger
{
    public static function log(array $data): ActivityLog
    {
        // Strip sensitive keys if provided in properties
        $props = $data['properties'] ?? [];
        if (is_array($props)) {
            foreach (['password','password_confirmation','token','_token','remember','current_password'] as $k) {
                if (array_key_exists($k, $props)) unset($props[$k]);
            }
        }
        $data['properties'] = $props;
        return ActivityLog::create($data);
    }

    public static function fromRequest(Request $request, Response $response, array $extra = []): void
    {
        // user might be null for guests
        $user = $request->user();

        // detect api by path or accept header
        $isApi = $request->is('api/*') || str_contains((string)$request->header('Accept'), 'application/json');

        $payload = [
            'user_id'    => $user?->id,
            'session_id' => $request->session()?->getId(),
            'ip'         => $request->ip(),
            'user_agent' => (string)$request->userAgent(),
            'method'     => strtoupper($request->getMethod()),
            'path'       => $request->path(),
            'route_name' => optional($request->route())->getName(),
            'status'     => method_exists($response,'getStatusCode') ? $response->getStatusCode() : null,
            'is_api'     => $isApi,
            'action'     => $extra['action'] ?? 'request',
            'message'    => $extra['message'] ?? null,
            'latency_ms' => $extra['latency_ms'] ?? null,
            'referer'    => (string)$request->headers->get('referer'),
            'properties' => $extra['properties'] ?? null,
            'subject_type' => $extra['subject_type'] ?? null,
            'subject_id'   => $extra['subject_id'] ?? null,
            'token_id'     => $extra['token_id'] ?? null,
            'token_name'   => $extra['token_name'] ?? null,
        ];

        self::log($payload);
    }
}
