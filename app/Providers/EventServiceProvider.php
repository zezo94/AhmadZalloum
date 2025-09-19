<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Failed;

use App\Listeners\LogRegistered;
use App\Listeners\LogSuccessfulLogin;
use App\Listeners\LogLogout;
use App\Listeners\LogFailedLogin;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        Registered::class => [LogRegistered::class],
        Login::class      => [LogSuccessfulLogin::class],
        Logout::class     => [LogLogout::class],
        Failed::class     => [LogFailedLogin::class],
    ];

    public function boot(): void {}
}
