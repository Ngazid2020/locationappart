<x-mail::message>
# Nouveau message de contact

**De :** {{ $contactMessage->name }} ({{ $contactMessage->email }})
@if ($contactMessage->phone)
**Téléphone :** {{ $contactMessage->phone }}
@endif
**Sujet :** {{ $contactMessage->subject_label }}

<x-mail::panel>
{{ $contactMessage->message }}
</x-mail::panel>

Répondez directement à cet email pour écrire à {{ $contactMessage->name }}.

<x-mail::button :url="url('/admin/contact-messages')">
Voir dans l'administration
</x-mail::button>

{{ config('app.name') }}
</x-mail::message>
