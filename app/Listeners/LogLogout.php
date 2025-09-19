<?php

namespace App\Listeners;

use App\Services\ActivityLogger;
use Illuminate\Auth\Events\Logout;

class LogLogout
{
    public function handle(Logout $event): void
    {
        ActivityLogger::log([
            'user_id'  => $event->user?->id,
            'action'   => 'logout',
            'message'  => 'User logged out',
        ]);
    }
}
