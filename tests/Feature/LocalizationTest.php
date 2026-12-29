<?php

namespace Tests\Feature;

use App\Http\Middleware\SetLocale;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Testing\TestResponse;
use Livewire\Livewire;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    private function villa(array $attributes = []): Property
    {
        return Property::factory()->create(array_merge([
            'name' => 'Villa Azur',
            'name_en' => 'Azure Villa',
            'short_description' => 'Vue mer et piscine privée',
            'short_description_en' => 'Sea view and private pool',
            'city' => 'Nice',
            'base_price' => 1250,
            'max_guests' => 6,
            'bedrooms' => 3,
            'amenities' => ['Piscine privée', 'Équipement personnalisé'],
        ], $attributes));
    }

    public function test_les_pages_anglaises_existent_et_sont_en_anglais(): void
    {
        $this->villa();

        $this->get('/en')
            ->assertOk()
            ->assertSee('<html lang="en"', false)
            ->assertSee('Check availability')
            ->assertSee('Our properties')
            ->assertDontSee('Vérifier les disponibilités');

        $this->get('/en/properties')->assertOk()->assertSee('Choose your stay');
        $this->get('/en/contact')->assertOk()->assertSee('Write to us');
        $this->get('/en/property/villa-azur')->assertOk()->assertSee('What this place offers');
    }

    public function test_le_francais_reste_la_langue_par_defaut(): void
    {
        $this->villa();

        $this->get('/')
            ->assertOk()
            ->assertSee('<html lang="fr"', false)
            ->assertSee('Vérifier les disponibilités')
            ->assertSee('Villa Azur')
            ->assertDontSee('Azure Villa');
    }

    public function test_les_contenus_des_logements_sont_traduits(): void
    {
        $this->villa();

        $this->get('/en/property/villa-azur')
            ->assertSee('Azure Villa')
            ->assertSee('Sea view and private pool')
            ->assertSee('Private pool')            // équipement prédéfini traduit
            ->assertSee('Équipement personnalisé') // équipement libre : laissé tel quel
            ->assertSee('€1,250')
            ->assertSee('<title>Azure Villa in Nice | '.config('app.name').'</title>', false);
    }

    public function test_sans_traduction_le_texte_francais_est_affiche(): void
    {
        $this->villa(['name_en' => null, 'short_description_en' => '']);

        $this->get('/en/property/villa-azur')
            ->assertOk()
            ->assertSee('Villa Azur')
            ->assertSee('Vue mer et piscine privée');
    }

    public function test_chaque_page_declare_ses_versions_linguistiques(): void
    {
        $this->villa();

        foreach (['/propriete/villa-azur', '/en/property/villa-azur'] as $uri) {
            $this->get($uri)
                ->assertSee('<link rel="alternate" hreflang="fr" href="'.url('/propriete/villa-azur').'">', false)
                ->assertSee('<link rel="alternate" hreflang="en" href="'.url('/en/property/villa-azur').'">', false)
                ->assertSee('<link rel="alternate" hreflang="x-default" href="'.url('/propriete/villa-azur').'">', false);
        }

        $this->get('/en/property/villa-azur?checkIn=2027-07-01')
            ->assertSee('<link rel="canonical" href="'.url('/en/property/villa-azur').'">', false)
            ->assertSee('<meta property="og:locale" content="en_GB">', false);
    }

    public function test_le_selecteur_de_langue_pointe_vers_la_meme_page(): void
    {
        $this->get('/contact')
            ->assertSee('href="'.url('/en/contact').'" hreflang="en"', false);

        $this->get('/en/contact')
            ->assertSee('href="'.url('/contact').'" hreflang="fr"', false);
    }

    public function test_les_liens_internes_restent_dans_la_langue_choisie(): void
    {
        $this->villa();

        $this->get('/en/properties')
            ->assertSee('href="'.url('/en/property/villa-azur').'"', false)
            ->assertSee('href="'.url('/en/contact').'"', false)
            ->assertDontSee('href="'.url('/propriete/villa-azur').'"', false);
    }

    public function test_le_sitemap_contient_les_deux_langues(): void
    {
        $this->villa();

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('<loc>'.url('/en/property/villa-azur').'</loc>', false)
            ->assertSee('<loc>'.url('/propriete/villa-azur').'</loc>', false)
            ->assertSee('<xhtml:link rel="alternate" hreflang="en" href="'.url('/en/contact').'"/>', false);
    }

    public function test_les_actions_livewire_gardent_la_langue_de_la_page(): void
    {
        RateLimiter::clear('contact:127.0.0.1');

        $this->assertContains(SetLocale::class, Livewire::getPersistentMiddleware());

        $page = $this->get('/en/contact')->assertOk();

        // Soumission du formulaire vide, comme le ferait le navigateur.
        $response = $this->callLivewireAction($page, 'send');

        $response->assertOk();
        $this->assertStringContainsString('Please enter your name.', $response->getContent());
        $this->assertStringNotContainsString('Indiquez votre nom.', $response->getContent());
    }

    /**
     * Rejoue une action Livewire à partir du HTML d'une page (comme le navigateur).
     */
    private function callLivewireAction(TestResponse $page, string $method): TestResponse
    {
        preg_match('/wire:snapshot="([^"]+)"/', $page->getContent(), $matches);
        $snapshot = html_entity_decode($matches[1], ENT_QUOTES);

        return $this->withHeaders(['X-Livewire' => 'true'])->postJson('/livewire/update', [
            '_token' => csrf_token(),
            'components' => [[
                'snapshot' => $snapshot,
                'updates' => new \stdClass,
                'calls' => [['path' => '', 'method' => $method, 'params' => []]],
            ]],
        ]);
    }
}
