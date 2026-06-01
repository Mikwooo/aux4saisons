<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Ajoute des en-têtes HTTP de sécurité à toutes les réponses.
     *
     * Ces en-têtes sont une couche de défense côté navigateur :
     * - X-Frame-Options    : protège contre le clickjacking
     * - X-Content-Type-Options : empêche le MIME sniffing
     * - Referrer-Policy    : limite la fuite d'URL via le header Referer
     * - HSTS               : force HTTPS (actif uniquement en production)
     * - Permissions-Policy : désactive les fonctions sensibles (caméra, micro, etc.)
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Clickjacking : interdit l'affichage du site en iframe
        $response->headers->set('X-Frame-Options', 'DENY');

        // MIME sniffing : empêche le navigateur de deviner le type d'un fichier
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Referrer : envoie juste l'origine (pas l'URL complète) aux sites externes
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Permissions : on désactive caméra, micro et géolocalisation (pas utiles ici)
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // HSTS : actif uniquement en production (HTTPS requis)
        if (app()->environment('production')) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
