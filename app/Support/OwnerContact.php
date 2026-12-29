<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Coordonnées du propriétaire, saisies dans l'admin (page « Coordonnées »).
 */
class OwnerContact
{
    public const SETTING_KEY = 'owner_contact';

    public const PHONE_TYPES = [
        'mobile' => 'Mobile',
        'landline' => 'Fixe',
        'whatsapp' => 'WhatsApp',
    ];

    public function __construct(private array $data) {}

    public static function load(): self
    {
        return new self(Setting::getValue(self::SETTING_KEY, []) + self::defaults());
    }

    public static function defaults(): array
    {
        return [
            'name' => null,
            'company' => null,
            'email' => null,
            'phones' => [],
            'address' => null,
            'postal_code' => null,
            'city' => null,
            'country' => null,
            'availability_hours' => null,
            'availability_hours_en' => null,
            'show_on_contact_page' => true,
        ];
    }

    public function toArray(): array
    {
        return $this->data;
    }

    public function name(): ?string
    {
        return $this->data['name'];
    }

    public function company(): ?string
    {
        return $this->data['company'];
    }

    public function email(): ?string
    {
        return $this->data['email'];
    }

    public function availabilityHours(): ?string
    {
        if (app()->getLocale() === 'en' && filled($this->data['availability_hours_en'] ?? null)) {
            return $this->data['availability_hours_en'];
        }

        return $this->data['availability_hours'];
    }

    public function isPublic(): bool
    {
        return (bool) $this->data['show_on_contact_page'];
    }

    /**
     * Destinataire des messages de contact : email saisi dans l'admin,
     * sinon l'adresse MAIL_OWNER_ADDRESS du .env.
     */
    public function notificationEmail(): string
    {
        return $this->email() ?: config('mail.owner_address');
    }

    /**
     * @return array<int, array{type: string, type_label: string, number: string, note: ?string, href: string}>
     */
    public function phones(): array
    {
        return collect($this->data['phones'] ?? [])
            ->filter(fn ($phone) => filled($phone['number'] ?? null))
            ->map(function (array $phone) {
                $type = $phone['type'] ?? 'mobile';
                $digits = preg_replace('/[^0-9+]/', '', $phone['number']);

                return [
                    'type' => $type,
                    'type_label' => self::PHONE_TYPES[$type] ?? $type,
                    'number' => $phone['number'],
                    'note' => $phone['note'] ?? null,
                    'href' => $type === 'whatsapp'
                        ? 'https://wa.me/'.ltrim($digits, '+')
                        : 'tel:'.$digits,
                ];
            })
            ->values()
            ->all();
    }

    public function fullAddress(): ?string
    {
        $cityLine = trim(($this->data['postal_code'] ?? '').' '.($this->data['city'] ?? ''));

        $parts = array_filter([$this->data['address'], $cityLine, $this->data['country']]);

        return $parts ? implode(', ', $parts) : null;
    }

    public function hasAnyPublicInfo(): bool
    {
        return $this->isPublic()
            && ($this->name() || $this->email() || $this->phones() || $this->fullAddress());
    }
}
