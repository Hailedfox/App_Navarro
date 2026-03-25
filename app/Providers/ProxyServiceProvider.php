<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\ProxyService;

class ProxyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Registramos el ProxyService como un Singleton (una única instancia)
        $this->app->singleton(ProxyService::class, function ($app) {
            return new ProxyService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}