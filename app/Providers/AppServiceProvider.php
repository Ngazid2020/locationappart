<?php

namespace App\Providers;

use App\Http\Middleware\SetLocale;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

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
        // Les actions Livewire (/livewire/update) reprennent la langue de la page d'origine.
        Livewire::addPersistentMiddleware([
            SetLocale::class,
        ]);
    }
}
