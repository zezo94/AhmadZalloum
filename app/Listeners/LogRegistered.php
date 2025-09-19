<?php

namespace App\Listeners;

use App\Services\ActivityLogger;
use Illuminate\Auth\Events\Registered;

class LogRegistered
{
    public function handle(Registered $event): void
    {
        ActivityLogger::log([
            'user_id'  => $event->user->id,
            'action'   => 'registered',
            'message'  => 'User registered',
        ]);
    }
}
