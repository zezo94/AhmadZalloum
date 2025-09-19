<?php

namespace App\Listeners;

use App\Services\ActivityLogger;
use Illuminate\Auth\Events\Login;

class LogSuccessfulLogin
{
    public function handle(Login $event): void
    {
        ActivityLogger::log([
            'user_id'  => $event->user->id,
            'action'   => 'login',
            'message'  => 'User logged in',
            'properties' => [],
        ]);
    }
}
