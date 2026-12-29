<?php

namespace Tests\Feature;

use App\Livewire\HomePage;
use App\Livewire\PropertyIndex;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PropertyListingTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_page_logements_liste_uniquement_les_logements_actifs(): void
    {
        Property::factory()->create(['name' => 'Villa Azur']);
        Property::factory()->create(['name' => 'Studio Corail']);
        Property::factory()->inactive()->create(['name' => 'Maison Cachée']);

        $this->get('/logements')
            ->assertOk()
            ->assertSeeLivewire(PropertyIndex::class)
            ->assertSee('Villa Azur')
            ->assertSee('Studio Corail')
            ->assertDontSee('Maison Cachée')
            ->assertSee(route('property.show', 'villa-azur'), false);
    }

    public function test_le_logement_mis_en_avant_apparait_en_premier(): void
    {
        Property::factory()->create(['name' => 'Appartement Alizé']);
        Property::factory()->featured()->create(['name' => 'Villa Zéphyr']);

        $this->get('/logements')
            ->assertSeeInOrder(['Villa Zéphyr', 'Appartement Alizé'])
            ->assertSee('Coup de cœur');
    }

    public function test_la_page_logements_sans_logement_affiche_un_message(): void
    {
        $this->get('/logements')
            ->assertOk()
            ->assertSee('Aucun logement n\'est disponible pour le moment.', false);
    }

    public function test_un_seul_logement_peut_etre_mis_en_avant(): void
    {
        $first = Property::factory()->featured()->create();
        $second = Property::factory()->create();

        $second->update(['is_featured' => true]);

        $this->assertFalse($first->fresh()->is_featured);
        $this->assertTrue($second->fresh()->is_featured);
    }

    public function test_l_accueil_affiche_le_logement_mis_en_avant(): void
    {
        Property::factory()->create(['name' => 'Premier Créé']);
        $featured = Property::factory()->featured()->create(['name' => 'Logement Vedette']);

        Livewire::test(HomePage::class)
            ->assertSet('property.id', $featured->id);
    }

    public function test_sans_mise_en_avant_l_accueil_affiche_le_premier_logement_actif(): void
    {
        Property::factory()->inactive()->create();
        $first = Property::factory()->create();
        Property::factory()->create();

        $this->assertTrue(Property::featuredOrFirst()->is($first));
    }

    public function test_l_accueil_propose_les_autres_logements(): void
    {
        Property::factory()->featured()->create(['name' => 'Logement Vedette']);
        Property::factory()->create(['name' => 'Studio Corail']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Nos autres logements')
            ->assertSee('Studio Corail');
    }

    public function test_l_accueil_sans_autre_logement_n_affiche_pas_la_section(): void
    {
        Property::factory()->create();

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Nos autres logements');
    }

    public function test_le_menu_contient_le_lien_vers_les_logements(): void
    {
        $this->get('/contact')->assertSee('href="'.route('properties.index').'"', false);
    }
}
