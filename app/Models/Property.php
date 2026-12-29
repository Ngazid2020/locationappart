<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'base_price',
        'max_guests',
        'bedrooms',
        'bathrooms',
        'main_image',
        'images',
        'amenities',
        'address',
        'city',
        'latitude',
        'longitude',
        'is_active',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'images' => 'array',
            'amenities' => 'array',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Property $property) {
            if (empty($property->slug)) {
                $property->slug = Str::slug($property->name);
            }
            if (empty($property->images)) {
                $property->images = [];
            }
            if (empty($property->amenities)) {
                $property->amenities = [];
            }
        });

        static::updating(function (Property $property) {
            if ($property->isDirty('name')) {
                $property->slug = Str::slug($property->name);
            }
        });

        // Un seul logement mis en avant à la fois.
        static::saved(function (Property $property) {
            if ($property->is_featured) {
                static::query()
                    ->whereKeyNot($property->getKey())
                    ->where('is_featured', true)
                    ->update(['is_featured' => false]);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Ordre d'affichage public : le logement mis en avant d'abord, puis par nom.
     */
    public function scopeOrdered($query)
    {
        return $query->orderByDesc('is_featured')->orderBy('name');
    }

    /**
     * Logement affiché sur la page d'accueil : celui mis en avant,
     * sinon le premier logement actif créé.
     */
    public static function featuredOrFirst(): ?self
    {
        return static::active()
            ->orderByDesc('is_featured')
            ->orderBy('id')
            ->first();
    }

    /**
     * URL publique de l'image principale (fichier stocké ou URL externe).
     */
    public function getMainImageUrlAttribute(): ?string
    {
        if (! $this->main_image) {
            return null;
        }

        return str_starts_with($this->main_image, 'http')
            ? $this->main_image
            : asset('storage/'.$this->main_image);
    }

    public function getAllImages(): array
    {
        $images = $this->images ?? [];

        if (isset($images[0]) && is_array($images[0]) && isset($images[0]['url'])) {
            $images = array_column($images, 'url');
        }

        if ($this->main_image) {
            array_unshift($images, $this->main_image);
        }

        return array_filter($images);
    }

    /**
     * Calcule le prix total pour une période donnée
     */
    public function calculateTotalPrice(string $checkIn, string $checkOut): float
    {
        $start = Carbon::parse($checkIn);
        $end = Carbon::parse($checkOut);
        $nights = $start->diffInDays($end);

        return (float) $this->base_price * $nights;
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Vérifie si la propriété est disponible pour une période donnée
     */
    public function isAvailable(string $checkIn, string $checkOut): bool
    {
        return ! $this->bookings()
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($checkIn, $checkOut) {
                // Chevauchement de dates
                $query->where(function ($q) use ($checkIn, $checkOut) {
                    $q->where('check_in', '<=', $checkOut)
                        ->where('check_out', '>', $checkIn);
                });
            })
            ->exists();
    }

    /**
     * Récupère les réservations qui entrent en conflit avec une période
     */
    public function getConflictingBookings(string $checkIn, string $checkOut)
    {
        return $this->bookings()
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->where(function ($q) use ($checkIn, $checkOut) {
                    $q->where('check_in', '<=', $checkOut)
                        ->where('check_out', '>', $checkIn);
                });
            })
            ->get();
    }
}
