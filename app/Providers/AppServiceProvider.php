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
        $this->configureRateLimiters();
    }

    /**
     * Définit les limites de requêtes pour les différentes routes.
     * Protège contre le bruteforce, le spam et les attaques par déni de service.
     */
    protected function configureRateLimiters(): void
    {
        // Authentification : 5 tentatives par minute par IP
        // Protège contre le bruteforce sur /login, /register, /forgot-password
        RateLimiter::for('auth', function (Request $request) {
            return Limit::perMinute(5)
                ->by($request->ip())
                ->response(function () {
                    return response()->view('errors.too-many-requests', [
                        'message' => 'Trop de tentatives de connexion. Veuillez patienter une minute avant de réessayer.',
                    ], 429);
                });
        });

        // Soumission de formulaires sensibles : 3 par minute par IP
        // Protège /panier-du-jour (POST) et /contact (POST) contre le spam
        RateLimiter::for('forms', function (Request $request) {
            return Limit::perMinute(3)
                ->by($request->ip())
                ->response(function () {
                    return response()->view('errors.too-many-requests', [
                        'message' => 'Vous envoyez trop de formulaires. Merci de patienter une minute.',
                    ], 429);
                });
        });

        // Routes publiques générales : 60 par minute par IP
        // Anti-DDoS basique sans gêner les vrais visiteurs
        RateLimiter::for('public', function (Request $request) {
            return Limit::perMinute(60)->by($request->ip());
        });

        // Back-office Filament : 30 requêtes par minute par utilisateur connecté
        // Limite raisonnable pour un usage humain, bloque les bots
        RateLimiter::for('admin', function (Request $request) {
            return Limit::perMinute(30)->by(optional($request->user())->id ?: $request->ip());
        });
    }
}
