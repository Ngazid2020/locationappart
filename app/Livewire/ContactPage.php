<?php

namespace App\Livewire;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\Property;
use App\Support\Localization;
use App\Support\OwnerContact;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Component;

class ContactPage extends Component
{
    /** Nombre maximal d'envois par adresse IP sur la fenêtre de 10 minutes. */
    private const MAX_ATTEMPTS = 3;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $subject = 'availability';

    public string $message = '';

    /** Champ piège invisible : un humain le laisse vide, un robot le remplit. */
    public string $website = '';

    public bool $sent = false;

    public function mount(): void
    {
        if ($user = auth()->user()) {
            $this->name = $user->name;
            $this->email = $user->email;
        }

        $subject = (string) request()->query('subject', '');

        if (array_key_exists($subject, ContactMessage::SUBJECTS)) {
            $this->subject = $subject;
        }
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+().\s-]+$/'],
            'subject' => ['required', Rule::in(array_keys(ContactMessage::SUBJECTS))],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => __('Indiquez votre nom.'),
            'name.min' => __('Votre nom doit contenir au moins 2 caractères.'),
            'email.required' => __('Indiquez votre adresse email pour que nous puissions vous répondre.'),
            'email.email' => __('Cette adresse email n\'est pas valide.'),
            'phone.regex' => __('Ce numéro de téléphone n\'est pas valide.'),
            'subject.in' => __('Choisissez un sujet dans la liste.'),
            'message.required' => __('Écrivez votre message.'),
            'message.min' => __('Votre message doit contenir au moins 10 caractères.'),
            'message.max' => __('Votre message ne doit pas dépasser 3000 caractères.'),
        ];
    }

    public function send(): void
    {
        $validated = $this->validate();

        // Robot détecté : on simule un succès sans rien enregistrer.
        if ($this->website !== '') {
            $this->sent = true;

            return;
        }

        $key = 'contact:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $minutes = (int) ceil(RateLimiter::availableIn($key) / 60);
            $this->addError('message', __('Vous avez envoyé plusieurs messages récemment. Réessayez dans :minutes minute(s).', ['minutes' => $minutes]));

            return;
        }

        RateLimiter::hit($key, 600);

        $contactMessage = ContactMessage::create([
            ...$validated,
            'phone' => $validated['phone'] ?: null,
        ]);

        // Le message est enregistré : un échec d'envoi d'email ne doit pas bloquer le visiteur.
        try {
            Mail::to(OwnerContact::load()->notificationEmail())
                ->locale(Localization::DEFAULT) // le propriétaire reçoit toujours l'email en français
                ->send(new ContactMessageReceived($contactMessage));
        } catch (\Throwable $e) {
            Log::error('Échec de l\'envoi de l\'email de contact', [
                'contact_message_id' => $contactMessage->id,
                'error' => $e->getMessage(),
            ]);
        }

        $this->reset(['phone', 'message']);
        $this->sent = true;
    }

    public function sendAnother(): void
    {
        $this->sent = false;
    }

    public function render()
    {
        return view('livewire.contact-page', [
            'subjects' => ContactMessage::SUBJECTS,
            'property' => Property::featuredOrFirst(),
            'owner' => OwnerContact::load(),
        ])->layout('components.layouts.app', [
            'title' => __('Contact'),
            'description' => __('Une question sur un logement, vos dates ou votre séjour ? Contactez directement le propriétaire : réponse personnalisée sous 24 heures.'),
        ]);
    }
}
