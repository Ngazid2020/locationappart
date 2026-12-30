<?php

namespace App\Livewire;

use App\Livewire\Concerns\HasStayValidationMessages;
use App\Models\Property;
use Carbon\Carbon;
use Livewire\Component;

class PropertyShow extends Component
{
    use HasStayValidationMessages;

    public ?Property $property = null;

    public string $checkIn = '';

    public string $checkOut = '';

    public int $guests = 2;

    public float $totalPrice = 0;

    public int $nights = 0; // <-- AJOUT : Propriété pour le nombre de nuits

    public array $galleryImages = [];

    public function mount(string $slug): void
    {
        $this->property = Property::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $this->galleryImages = $this->property->getAllImages();
        $this->guests = min(2, $this->property->max_guests);

        if (request()->has('checkIn')) {
            $this->checkIn = request()->query('checkIn');
        }
        if (request()->has('checkOut')) {
            $this->checkOut = request()->query('checkOut');
        }
        if (request()->has('guests')) {
            $this->guests = (int) request()->query('guests');
        }

        // Calculer le prix et les nuits si les dates sont présentes
        if ($this->checkIn && $this->checkOut) {
            $this->calculatePricing();
        }
    }

    public function updated(string $propertyName): void
    {
        $this->validateOnly($propertyName, [
            'checkIn' => 'required|date|after_or_equal:today',
            'checkOut' => 'required|date|after:checkIn',
            'guests' => 'required|integer|min:1|max:'.($this->property?->max_guests ?? 10),
        ]);

        if ($this->checkIn && $this->checkOut && $this->property) {
            $this->calculatePricing();
        }
    }

    /**
     * Calcule le nombre de nuits et le prix du séjour.
     * Aucune vérification de disponibilité : plusieurs demandes peuvent
     * porter sur les mêmes dates, le propriétaire choisit laquelle confirmer.
     */
    private function calculatePricing(): void
    {
        try {
            $start = Carbon::parse($this->checkIn);
            $end = Carbon::parse($this->checkOut);

            // Calcul du nombre de nuits
            $this->nights = $start->diffInDays($end);

            // Calcul du prix
            $this->totalPrice = $this->property->calculateTotalPrice($this->checkIn, $this->checkOut);
        } catch (\Exception $e) {
            $this->totalPrice = 0;
            $this->nights = 0;
        }
    }

    public function requestBooking(): void
    {
        $this->validate([
            'checkIn' => 'required|date|after_or_equal:today',
            'checkOut' => 'required|date|after:checkIn',
            'guests' => 'required|integer|min:1|max:'.$this->property->max_guests,
        ]);

        // Plusieurs personnes peuvent demander les mêmes dates :
        // la demande est toujours enregistrée « en attente ».
        $booking = $this->property->bookings()->create([
            'guest_name' => auth()->user()?->name ?? 'Client',
            'guest_email' => auth()->user()?->email ?? 'client@email.com',
            'check_in' => $this->checkIn,
            'check_out' => $this->checkOut,
            'guests' => $this->guests,
            'total_price' => $this->totalPrice,
            'status' => 'pending',
        ]);

        session()->flash('booking_request', [
            'property' => $this->property->localized('name'),
            'checkIn' => $this->checkIn,
            'checkOut' => $this->checkOut,
            'guests' => $this->guests,
            'total' => $this->totalPrice,
            'id' => $booking->id,
        ]);
    }

    public function render()
    {
        return view('livewire.property-show')->layout('components.layouts.app', [
            'title' => $this->property->city
                ? __(':name à :city', ['name' => $this->property->localized('name'), 'city' => $this->property->city])
                : $this->property->localized('name'),
            'description' => $this->property->seoDescription(),
            'image' => $this->property->main_image_url,
            // Sans les paramètres de dates : une seule URL indexée par logement.
            'canonical' => localized_route('property.show', $this->property->slug),
            'schema' => [
                $this->property->toStructuredData(),
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => __('Accueil'), 'item' => localized_route('home')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => __('Nos logements'), 'item' => localized_route('properties.index')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $this->property->localized('name')],
                    ],
                ],
            ],
        ]);
    }
}
