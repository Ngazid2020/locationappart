<?php

namespace App\Livewire;

use App\Models\Property;
use Livewire\Component;

class PropertyIndex extends Component
{
    public function render()
    {
        $properties = Property::active()->ordered()->get();

        $cities = $properties->pluck('city')->filter()->unique()->values();

        return view('livewire.property-index', [
            'properties' => $properties,
        ])->layout('components.layouts.app', [
            'title' => __('Nos logements'),
            'description' => $cities->isNotEmpty()
                ? __('Découvrez nos :count logements de vacances à :cities : photos, équipements, prix par nuit et réservation en direct auprès du propriétaire.', ['count' => $properties->count(), 'cities' => $cities->implode(', ')])
                : __('Découvrez nos :count logements de vacances : photos, équipements, prix par nuit et réservation en direct auprès du propriétaire.', ['count' => $properties->count()]),
            'image' => $properties->first()?->main_image_url,
            'schema' => [[
                '@context' => 'https://schema.org',
                '@type' => 'ItemList',
                'itemListElement' => $properties->values()->map(fn (Property $property, int $index) => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'url' => localized_route('property.show', $property->slug),
                    'name' => $property->localized('name'),
                ])->all(),
            ]],
        ]);
    }
}
