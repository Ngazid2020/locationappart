<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Support\Localization;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    /**
     * Plan du site lu par Google : chaque page publique dans chaque langue,
     * avec ses versions alternatives (hreflang).
     */
    public function sitemap(): Response
    {
        $properties = Property::active()->ordered()->get(['slug', 'updated_at']);
        $lastUpdate = $properties->max('updated_at');

        $pages = collect([
            ['route' => 'home', 'parameters' => [], 'lastmod' => $lastUpdate, 'priority' => '1.0'],
            ['route' => 'properties.index', 'parameters' => [], 'lastmod' => $lastUpdate, 'priority' => '0.9'],
        ])
            ->merge($properties->map(fn (Property $property) => [
                'route' => 'property.show',
                'parameters' => [$property->slug],
                'lastmod' => $property->updated_at,
                'priority' => '0.8',
            ]))
            ->push(['route' => 'contact', 'parameters' => [], 'lastmod' => null, 'priority' => '0.5']);

        $urls = $pages->flatMap(function (array $page) {
            $alternates = collect(Localization::LOCALES)
                ->mapWithKeys(fn ($label, $locale) => [
                    $locale => Localization::route($page['route'], $page['parameters'], $locale),
                ]);

            return $alternates->map(fn (string $url) => [
                'loc' => $url,
                'lastmod' => $page['lastmod'],
                'priority' => $page['priority'],
                'alternates' => $alternates->all(),
            ])->values();
        });

        return response()
            ->view('seo.sitemap', ['urls' => $urls, 'defaultLocale' => Localization::DEFAULT])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /**
     * Consignes pour les robots : tout le site sauf l'administration.
     * Hors production, tout est bloqué pour éviter d'indexer un site de test.
     */
    public function robots(): Response
    {
        $lines = app()->isProduction()
            ? [
                'User-agent: *',
                'Disallow: /admin',
                'Disallow: /livewire',
                '',
                'Sitemap: '.route('sitemap'),
            ]
            : [
                'User-agent: *',
                'Disallow: /',
            ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
