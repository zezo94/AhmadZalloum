<?php

namespace App\Http\Middleware;

use App\Enums\ProfileStatus;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveProfile
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ($user->profile_status === ProfileStatus::Blocked || $user->profile_status === ProfileStatus::NotActive)) {
            // اطرد المستخدم وامنع الوصول
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'login' => 'Your account is not active or has been blocked.',
            ])->with('error', 'Your account is not active or has been blocked.');
        }

        return $next($request);
    }
}
