<?php

namespace App\Livewire;

use App\Livewire\Concerns\HasStayValidationMessages;
use App\Models\Property;
use App\Support\Localization;
use Livewire\Component;

class HomePage extends Component
{
    use HasStayValidationMessages;

    public $property;

    public string $checkIn = '';

    public string $checkOut = '';

    public int $guests = 2;

    public array $galleryImages = [];

    public function mount(): void
    {
        $this->property = Property::featuredOrFirst();
        if ($this->property) {
            $this->galleryImages = $this->property->getAllImages();
            $this->guests = min(2, $this->property->max_guests);
        }
    }

    public function updated(string $propertyName): void
    {
        $this->validateOnly($propertyName, [
            'checkIn' => 'required|date|after_or_equal:today',
            'checkOut' => 'required|date|after:checkIn',
            'guests' => 'required|integer|min:1|max:'.($this->property?->max_guests ?? 10),
        ]);
    }

    public function searchAvailability(): void
    {
        $validated = $this->validate([
            'checkIn' => 'required|date|after_or_equal:today',
            'checkOut' => 'required|date|after:checkIn',
            'guests' => 'required|integer|min:1|max:'.($this->property->max_guests ?? 10),
        ]);

        // Redirection vers la page de détail avec les dates en paramètres
        $this->redirectRoute(Localization::routeName('property.show'), [
            'slug' => $this->property->slug,
            'checkIn' => $validated['checkIn'],
            'checkOut' => $validated['checkOut'],
            'guests' => $validated['guests'],
        ]);
    }

    public function render()
    {
        return view('livewire.home-page', [
            'galleryImages' => $this->galleryImages,
            'otherProperties' => $this->property
                ? Property::active()->whereKeyNot($this->property->id)->ordered()->limit(3)->get()
                : collect(),
        ])->layout('components.layouts.app', [
            'title' => $this->property
                ? ($this->property->city
                    ? __(':name – Location de vacances à :city', ['name' => $this->property->localized('name'), 'city' => $this->property->city])
                    : __(':name – Location de vacances', ['name' => $this->property->localized('name')]))
                : null,
            'description' => $this->property?->seoDescription(),
            'image' => $this->property?->main_image_url,
            'canonical' => localized_route('home'),
            'schema' => $this->property ? [$this->property->toStructuredData()] : [],
        ]);
    }
}
