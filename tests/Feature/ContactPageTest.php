<?php

namespace Tests\Feature;

use App\Livewire\ContactPage;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\Setting;
use App\Models\User;
use App\Support\OwnerContact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        RateLimiter::clear('contact:127.0.0.1');
        config(['mail.owner_address' => 'proprietaire@example.com']);
    }

    private function fillValidForm()
    {
        return Livewire::test(ContactPage::class)
            ->set('name', 'Marie Dupont')
            ->set('email', 'marie@example.com')
            ->set('phone', '+33 6 12 34 56 78')
            ->set('subject', 'availability')
            ->set('message', 'Bonjour, le logement est-il libre en août ?');
    }

    public function test_la_page_contact_est_accessible(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSeeLivewire(ContactPage::class)
            ->assertSee('Écrivez-nous');
    }

    public function test_un_message_valide_est_enregistre_et_envoye_au_proprietaire(): void
    {
        $this->fillValidForm()
            ->call('send')
            ->assertHasNoErrors()
            ->assertSet('sent', true)
            ->assertSee('Message envoyé');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Marie Dupont',
            'email' => 'marie@example.com',
            'subject' => 'availability',
            'read_at' => null,
        ]);

        Mail::assertSent(ContactMessageReceived::class, function (ContactMessageReceived $mail) {
            return $mail->hasTo('proprietaire@example.com')
                && $mail->hasReplyTo('marie@example.com');
        });
    }

    public function test_les_champs_obligatoires_sont_valides(): void
    {
        Livewire::test(ContactPage::class)
            ->set('subject', 'inconnu')
            ->call('send')
            ->assertHasErrors([
                'name' => 'required',
                'email' => 'required',
                'message' => 'required',
                'subject' => 'in',
            ]);

        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_un_email_ou_un_telephone_invalide_est_refuse(): void
    {
        $this->fillValidForm()
            ->set('email', 'pas-un-email')
            ->set('phone', 'appelez-moi')
            ->call('send')
            ->assertHasErrors(['email' => 'email', 'phone' => 'regex']);
    }

    public function test_le_telephone_est_facultatif(): void
    {
        $this->fillValidForm()
            ->set('phone', '')
            ->call('send')
            ->assertHasNoErrors();

        $this->assertNull(ContactMessage::first()->phone);
    }

    public function test_le_champ_piege_bloque_les_robots_sans_le_signaler(): void
    {
        $this->fillValidForm()
            ->set('website', 'http://spam.example')
            ->call('send')
            ->assertSet('sent', true);

        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_les_envois_sont_limites_a_trois_par_dix_minutes(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $this->fillValidForm()->call('send')->assertHasNoErrors();
        }

        $this->fillValidForm()
            ->call('send')
            ->assertHasErrors('message')
            ->assertSet('sent', false);

        $this->assertDatabaseCount('contact_messages', 3);
    }

    public function test_un_utilisateur_connecte_voit_ses_coordonnees_pre_remplies(): void
    {
        $user = User::factory()->create(['name' => 'Jean Martin', 'email' => 'jean@example.com']);

        Livewire::actingAs($user)
            ->test(ContactPage::class)
            ->assertSet('name', 'Jean Martin')
            ->assertSet('email', 'jean@example.com');
    }

    public function test_le_sujet_peut_etre_preselectionne_par_l_url(): void
    {
        Livewire::withQueryParams(['subject' => 'booking'])
            ->test(ContactPage::class)
            ->assertSet('subject', 'booking');

        Livewire::withQueryParams(['subject' => 'nimporte-quoi'])
            ->test(ContactPage::class)
            ->assertSet('subject', 'availability');
    }

    public function test_le_lien_repondre_ouvre_gmail_pre_rempli(): void
    {
        $message = ContactMessage::factory()->create([
            'name' => 'Marie Dupont',
            'email' => 'marie@example.com',
            'subject' => 'booking',
            'message' => "Bonjour,\nest-ce libre en août ?",
        ]);

        $url = $message->gmailReplyUrl();
        parse_str(parse_url($url, PHP_URL_QUERY), $query);

        $this->assertStringStartsWith('https://mail.google.com/mail/?', $url);
        $this->assertSame('cm', $query['view']);
        $this->assertSame('marie@example.com', $query['to']);
        $this->assertSame('Re : Réservation en cours', $query['su']);
        $this->assertStringContainsString('Bonjour Marie Dupont,', $query['body']);
        $this->assertStringContainsString("> Bonjour,\n> est-ce libre en août ?", $query['body']);
    }

    public function test_gmail_s_ouvre_sur_le_compte_du_proprietaire_s_il_est_gmail(): void
    {
        $message = ContactMessage::factory()->create();

        Setting::setValue(OwnerContact::SETTING_KEY, ['email' => 'proprio@gmail.com']);
        parse_str(parse_url($message->gmailReplyUrl(), PHP_URL_QUERY), $query);
        $this->assertSame('proprio@gmail.com', $query['authuser']);

        Setting::setValue(OwnerContact::SETTING_KEY, ['email' => 'proprio@outlook.fr']);
        parse_str(parse_url($message->gmailReplyUrl(), PHP_URL_QUERY), $query);
        $this->assertArrayNotHasKey('authuser', $query);
    }

    public function test_un_message_peut_etre_marque_comme_lu(): void
    {
        $message = ContactMessage::factory()->create();

        $this->assertSame(1, ContactMessage::unread()->count());

        $message->markAsRead();

        $this->assertTrue($message->fresh()->isRead());
        $this->assertSame(0, ContactMessage::unread()->count());
    }
}
