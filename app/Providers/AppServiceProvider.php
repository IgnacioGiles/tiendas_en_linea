<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema; // ← Esta línea faltaba
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Deshabilitar migraciones predeterminadas
        if (!class_exists('CreateUsersTable')) {
            $this->app->register('Illuminate\Foundation\Providers\ConsoleSupportServiceProvider');
        }
    }

    public function boot(): void
    {
        // Configurar longitud por defecto para strings en PostgreSQL
        Schema::defaultStringLength(191);
    }
}