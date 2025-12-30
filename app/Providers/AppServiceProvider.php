<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Mail; // <--- IMPORTANT
use Symfony\Component\Mailer\Bridge\Brevo\Transport\BrevoApiTransport; // <--- IMPORTANT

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
        // On apprend à Laravel ce que signifie "brevo"
        Mail::extend('brevo', function () {
            return new BrevoApiTransport(config('services.brevo.key'));
        });
    }
}
