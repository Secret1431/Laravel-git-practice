<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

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
        Gate::define('access-admin', function ($user) {
            return $user->role === 'Admin';
        });

        Gate::define('access-staff', function ($user) {
            return $user->role === 'Staff';
        });

        Gate::define('access-employee', function ($user) {
            return $user->role === 'Employee';
        });
        
    }
}
