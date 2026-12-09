<?php

namespace App\Providers;

use App\Observers\AuditLogger;
use App\Observers\EmailNotifier;
use App\Observers\PushNotifier;
use App\Observers\SmsNotifier;
use App\Services\PriceObservable;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PriceObservable::class);
    }

    public function boot(PriceObservable $prices): void
    {
        $prices->subscribe($this->app->make(EmailNotifier::class));
        $prices->subscribe($this->app->make(PushNotifier::class));
        $prices->subscribe($this->app->make(SmsNotifier::class));
        $prices->subscribe($this->app->make(AuditLogger::class));
    }
}
