<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
use Laravel\Passport\Passport;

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
        //Passport::authorizationView('auth');

        Passport::authorizationView(
            fn () => Inertia::render('auth/AuthApprove', [
                'auth_token' => request()->session()->get('authToken'),
                'client_id' => request()->get('client_id'),
                'state' => request()->get('state'),
                'csrf_token' => csrf_token(),
            ])
        );
    }
}
