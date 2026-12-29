<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    /**
     * Plan du site lu par Google : liste toutes les pages publiques à indexer.
     */
    public function sitemap(): Response
    {
        $properties = Property::active()->ordered()->get(['slug', 'updated_at']);
        $lastUpdate = $properties->max('updated_at');

        $urls = collect([
            ['loc' => url('/'), 'lastmod' => $lastUpdate, 'priority' => '1.0'],
            ['loc' => route('properties.index'), 'lastmod' => $lastUpdate, 'priority' => '0.9'],
        ])
            ->merge($properties->map(fn (Property $property) => [
                'loc' => route('property.show', $property->slug),
                'lastmod' => $property->updated_at,
                'priority' => '0.8',
            ]))
            ->push(['loc' => route('contact'), 'lastmod' => null, 'priority' => '0.5']);

        return response()
            ->view('seo.sitemap', ['urls' => $urls])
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
