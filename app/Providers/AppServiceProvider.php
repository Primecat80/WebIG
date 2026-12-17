<?php

namespace App\Providers;

use Illuminate\Http\Middleware\TrustProxies;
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
        // config/app.php convierte TRUSTED_PROXIES en un array. Aquí ya existe
        // el repositorio de configuración, incluso con `config:cache`.
        TrustProxies::at(config('app.trusted_proxies', []));
    }
}
