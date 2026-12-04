<?php

namespace App\Providers;

use App\Models\Transaksi;
use App\Models\User;
use App\Policies\TransaksiPolicy;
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
        Gate::policy(Transaksi::class, TransaksiPolicy::class);
        Gate::define('manage-user-roles', fn (User $user): bool => $user->role === 'admin');

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
