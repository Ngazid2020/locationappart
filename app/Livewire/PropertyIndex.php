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
            'title' => 'Nos logements',
            'description' => 'Découvrez nos '.$properties->count().' logements de vacances'
                .($cities->isNotEmpty() ? ' à '.$cities->implode(', ') : '')
                .' : photos, équipements, prix par nuit et réservation en direct auprès du propriétaire.',
            'image' => $properties->first()?->main_image_url,
            'schema' => [[
                '@context' => 'https://schema.org',
                '@type' => 'ItemList',
                'itemListElement' => $properties->values()->map(fn (Property $property, int $index) => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'url' => route('property.show', $property->slug),
                    'name' => $property->name,
                ])->all(),
            ]],
        ]);
    }
}
