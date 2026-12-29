<?php

namespace Tests\Feature;

use App\Filament\Pages\OwnerContactSettings;
use App\Livewire\ContactPage;
use App\Mail\ContactMessageReceived;
use App\Models\Setting;
use App\Models\User;
use App\Support\OwnerContact;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class OwnerContactSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create());
    }

    private function saveOwner(array $overrides = []): void
    {
        Setting::setValue(OwnerContact::SETTING_KEY, array_merge([
            'name' => 'Ahmed Saïd',
            'company' => 'Villa Riviera SARL',
            'email' => 'ahmed@example.com',
            'phones' => [
                ['type' => 'mobile', 'number' => '+269 333 12 34', 'note' => null],
                ['type' => 'whatsapp', 'number' => '+33 6 12 34 56 78', 'note' => 'Réponse rapide'],
            ],
            'address' => '12 rue des Palmiers',
            'postal_code' => '97600',
            'city' => 'Mamoudzou',
            'country' => 'France',
            'availability_hours' => '9h – 19h',
            'show_on_contact_page' => true,
        ], $overrides));
    }

    public function test_l_admin_enregistre_les_coordonnees_et_plusieurs_telephones(): void
    {
        Livewire::test(OwnerContactSettings::class)
            ->fillForm([
                'name' => 'Ahmed Saïd',
                'email' => 'ahmed@example.com',
                'phones' => [
                    ['type' => 'mobile', 'number' => '+269 333 12 34', 'note' => ''],
                    ['type' => 'landline', 'number' => '02 69 61 00 00', 'note' => 'Bureau'],
                ],
                'city' => 'Mamoudzou',
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertNotified('Coordonnées enregistrées');

        $owner = OwnerContact::load();

        $this->assertSame('Ahmed Saïd', $owner->name());
        $this->assertSame('ahmed@example.com', $owner->email());
        $this->assertCount(2, $owner->phones());
        $this->assertSame('Fixe', $owner->phones()[1]['type_label']);
        $this->assertSame('tel:0269610000', $owner->phones()[1]['href']);
    }

    public function test_le_formulaire_admin_est_pre_rempli_avec_les_valeurs_enregistrees(): void
    {
        $this->saveOwner();

        Livewire::test(OwnerContactSettings::class)
            ->assertSchemaStateSet([
                'name' => 'Ahmed Saïd',
                'email' => 'ahmed@example.com',
                'city' => 'Mamoudzou',
            ]);
    }

    public function test_le_nom_l_email_et_un_numero_valide_sont_obligatoires(): void
    {
        Livewire::test(OwnerContactSettings::class)
            ->fillForm([
                'name' => '',
                'email' => 'pas-un-email',
                'phones' => [['type' => 'mobile', 'number' => 'abc', 'note' => '']],
            ])
            ->call('save')
            ->assertHasFormErrors(['name' => 'required', 'email' => 'email']);

        $this->assertNull(Setting::getValue(OwnerContact::SETTING_KEY));
    }

    public function test_la_page_contact_affiche_les_coordonnees(): void
    {
        $this->saveOwner();

        $this->get('/contact')
            ->assertOk()
            ->assertSee('Votre hôte')
            ->assertSee('Ahmed Saïd')
            ->assertSee('+269 333 12 34')
            ->assertSee('href="tel:+2693331234"', false)
            ->assertSee('href="https://wa.me/33612345678"', false)
            ->assertSee('12 rue des Palmiers, 97600 Mamoudzou, France');
    }

    public function test_les_coordonnees_peuvent_etre_masquees_sur_la_page_contact(): void
    {
        $this->saveOwner(['show_on_contact_page' => false]);

        $this->get('/contact')
            ->assertOk()
            ->assertDontSee('Votre hôte')
            ->assertDontSee('+269 333 12 34');
    }

    public function test_les_messages_sont_envoyes_a_l_email_saisi_dans_l_admin(): void
    {
        Mail::fake();
        $this->saveOwner(['email' => 'ahmed@example.com']);

        Livewire::test(ContactPage::class)
            ->set('name', 'Marie Dupont')
            ->set('email', 'marie@example.com')
            ->set('message', 'Bonjour, est-ce libre en août ?')
            ->call('send')
            ->assertHasNoErrors();

        Mail::assertSent(ContactMessageReceived::class, fn ($mail) => $mail->hasTo('ahmed@example.com'));
    }

    public function test_sans_email_saisi_le_message_part_vers_l_adresse_du_env(): void
    {
        config(['mail.owner_address' => 'fallback@example.com']);

        $this->assertSame('fallback@example.com', OwnerContact::load()->notificationEmail());
    }
}
