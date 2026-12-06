<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        // Q-49 : 5 demandes de commande ou de contact par heure et par adresse.
        RateLimiter::for('commande', fn (Request $request) => $this->limiteFormulaire($request));
        RateLimiter::for('contact', fn (Request $request) => $this->limiteFormulaire($request));
    }

    private function limiteFormulaire(Request $request): Limit
    {
        return Limit::perHour(5)
            ->by($request->ip())
            ->response(fn () => back()
                ->withInput($request->except('accord'))
                ->withErrors(['limite' => 'Trop de tentatives. Réessayez dans une heure.']));
    }
}
