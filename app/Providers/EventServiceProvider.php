<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Logout;
use App\Listeners\RecordLoginAttempt;
use Illuminate\Support\Facades\Log;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        Login::class => [RecordLoginAttempt::class],
        Failed::class => [RecordLoginAttempt::class],
        Logout::class => [RecordLoginAttempt::class],
    ];

    public function boot(): void
    {
        Log::info('EventServiceProvider booted, listeners registered', ['listen' => array_keys($this->listen)]);
    }
}
