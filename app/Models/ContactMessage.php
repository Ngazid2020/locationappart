<?php

namespace App\Models;

use App\Support\OwnerContact;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    /**
     * Sujets proposés dans le formulaire de contact.
     */
    public const SUBJECTS = [
        'availability' => 'Question sur les disponibilités',
        'booking' => 'Réservation en cours',
        'property' => 'Informations sur le logement',
        'other' => 'Autre demande',
    ];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }

    public function markAsRead(): void
    {
        if (! $this->isRead()) {
            $this->update(['read_at' => now()]);
        }
    }

    public function getSubjectLabelAttribute(): string
    {
        return self::SUBJECTS[$this->subject] ?? $this->subject;
    }

    /**
     * Lien qui ouvre la fenêtre « Nouveau message » de Gmail, pré-remplie
     * (destinataire, objet, message d'origine cité).
     *
     * Si l'email du propriétaire (page « Coordonnées ») est une adresse Gmail,
     * Gmail s'ouvre directement sur ce compte, même si plusieurs comptes
     * Google sont connectés dans le navigateur.
     */
    public function gmailReplyUrl(): string
    {
        $quoted = collect(preg_split('/\R/', (string) $this->message))
            ->map(fn (string $line) => '> '.$line)
            ->implode("\n");

        $body = "Bonjour {$this->name},\n\n\n\n"
            .'Le '.$this->created_at?->format('d/m/Y à H:i').", {$this->name} a écrit :\n"
            .$quoted;

        $parameters = [
            'view' => 'cm',
            'fs' => 1,
            'to' => $this->email,
            'su' => 'Re : '.$this->subject_label,
            'body' => $body,
        ];

        $ownerEmail = OwnerContact::load()->email();

        if ($ownerEmail && preg_match('/@(gmail|googlemail)\.com$/i', $ownerEmail)) {
            $parameters['authuser'] = $ownerEmail;
        }

        return 'https://mail.google.com/mail/?'.http_build_query($parameters, '', '&', PHP_QUERY_RFC3986);
    }
}
