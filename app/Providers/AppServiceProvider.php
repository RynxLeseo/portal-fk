<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Gate::define('access-admin', fn (User $user): bool => true);

        Gate::define('manage-posts', fn (User $user): bool => $user->isAdmin() || $user->isEditor());

        Gate::define('manage-users', fn (User $user): bool => $user->isAdmin());

        Gate::define('manage-webinars', fn (User $user): bool => $user->isAdmin());

        Gate::define('manage-registrations', fn (User $user): bool => $user->isAdmin());

        Gate::define('manage-content', fn (User $user): bool => $user->isAdmin());
    }
}
