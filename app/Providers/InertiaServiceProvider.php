<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;

class InertiaServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if (!tenant()) {
            return;
        }

        Inertia::share([
            'tenant_info' => fn () => tenant()
                ? [
                    'id' => tenant()->id,
                    'company_name' => tenant()->company_name,
                ]
                : null,
            'auth_user' => fn () => auth()->check()
                ? [
                    'id' => auth()->user()->id,
                    'name' => auth()->user()->name,
                    'email' => auth()->user()->email,
                ]
                : null,
        ]);
    }
}
