<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Mail;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        $redirectTo = config('mail.redirect_to');
        if ($this->app->environment('local') && is_string($redirectTo) && $redirectTo !== '') {
            Mail::alwaysTo($redirectTo);
        }
    }
}
