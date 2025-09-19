<?php

namespace App\Listeners;

use App\Services\ActivityLogger;
use Illuminate\Auth\Events\Failed;

class LogFailedLogin
{
    public function handle(Failed $event): void
    {
        ActivityLogger::log([
            'user_id'  => optional($event->user)->id,
            'action'   => 'login_failed',
            'message'  => 'Failed login attempt',
            'properties' => [
                'email' => $event->credentials['email'] ?? null,
            ],
        ]);
    }
}
