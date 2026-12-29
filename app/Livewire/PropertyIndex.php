<?php

namespace App\Livewire;

use App\Models\Property;
use Livewire\Component;

class PropertyIndex extends Component
{
    public function render()
    {
        return view('livewire.property-index', [
            'properties' => Property::active()->ordered()->get(),
        ])->layout('components.layouts.app', [
            'title' => 'Nos logements',
        ]);
    }
}
