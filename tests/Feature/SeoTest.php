<?php

namespace Tests\Feature;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_fiche_logement_a_titre_description_canonique_et_donnees_structurees(): void
    {
        $property = Property::factory()->create([
            'name' => 'Villa Azur',
            'city' => 'Nice',
            'short_description' => 'Vue mer panoramique et piscine privée',
            'base_price' => 250,
            'max_guests' => 6,
            'bedrooms' => 3,
        ]);

        $html = $this->get(route('property.show', $property->slug).'?checkIn=2027-07-01&checkOut=2027-07-08')
            ->assertOk()
            ->assertSee('<title>Villa Azur à Nice | '.config('app.name').'</title>', false)
            ->assertSee('<meta name="description" content="Vue mer panoramique et piscine privée. À Nice, jusqu&#039;à 6 personnes, 3 chambres, dès 250 € / nuit.">', false)
            // La canonique ignore les paramètres de dates
            ->assertSee('<link rel="canonical" href="'.route('property.show', 'villa-azur').'">', false)
            ->assertSee('<meta property="og:image"', false)
            ->getContent();

        preg_match('#<script type="application/ld\+json">(.+?)</script>#s', $html, $matches);
        $schema = json_decode($matches[1], true);

        $this->assertIsArray($schema);
        $types = array_column($schema, '@type');
        $this->assertContains('WebSite', $types);
        $this->assertContains('VacationRental', $types);
        $this->assertContains('BreadcrumbList', $types);

        $rental = collect($schema)->firstWhere('@type', 'VacationRental');
        $this->assertSame('Villa Azur', $rental['name']);
        $this->assertSame(6, $rental['containsPlace']['occupancy']['maxValue']);
        $this->assertSame('Nice', $rental['address']['addressLocality']);
    }

    public function test_chaque_page_publique_a_une_description(): void
    {
        Property::factory()->create();

        foreach (['/', '/logements', '/contact'] as $uri) {
            $this->get($uri)
                ->assertOk()
                ->assertSee('<meta name="description" content="', false)
                ->assertSee('<link rel="canonical"', false)
                ->assertSee('<html lang="fr"', false);
        }
    }

    public function test_le_site_ne_charge_aucune_police_externe(): void
    {
        Property::factory()->create();

        $this->get('/')
            ->assertOk()
            ->assertDontSee('fonts.googleapis.com', false)
            ->assertDontSee('fonts.bunny.net', false)
            ->assertDontSee('cdn.jsdelivr.net', false);
    }

    public function test_le_sitemap_liste_les_pages_et_les_logements_actifs(): void
    {
        Property::factory()->create(['name' => 'Villa Azur']);
        Property::factory()->inactive()->create(['name' => 'Maison Cachée']);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>'.url('/').'</loc>', false)
            ->assertSee('<loc>'.route('properties.index').'</loc>', false)
            ->assertSee('<loc>'.route('property.show', 'villa-azur').'</loc>', false)
            ->assertSee('<loc>'.route('contact').'</loc>', false)
            ->assertDontSee('maison-cachee', false);
    }

    public function test_robots_txt_en_production_autorise_le_site_et_pointe_vers_le_sitemap(): void
    {
        $this->app['env'] = 'production';

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap: '.route('sitemap'));
    }

    public function test_robots_txt_hors_production_bloque_l_indexation(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee("User-agent: *\nDisallow: /", false)
            ->assertDontSee('Sitemap:');
    }

    public function test_l_administration_n_est_pas_indexable(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertDontSee('fonts.bunny.net', false);
    }
}
