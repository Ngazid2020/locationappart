<?php

namespace App\Http\Middleware;

use App\Support\Localization;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Choisit la langue d'après le préfixe d'URL (/en/... => anglais, sinon français).
 * Déclaré « persistant » pour Livewire : les actions d'un composant
 * reprennent la langue de la page d'origine.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = Localization::fromRequest($request);

        app()->setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
