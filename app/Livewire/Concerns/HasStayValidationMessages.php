<?php

namespace App\Livewire\Concerns;

/**
 * Messages de validation des dates de séjour, traduits dans la langue courante.
 */
trait HasStayValidationMessages
{
    protected function messages(): array
    {
        return [
            'checkIn.required' => __('Choisissez une date d\'arrivée.'),
            'checkIn.date' => __('La date d\'arrivée n\'est pas valide.'),
            'checkIn.after_or_equal' => __('La date d\'arrivée ne peut pas être passée.'),
            'checkOut.required' => __('Choisissez une date de départ.'),
            'checkOut.date' => __('La date de départ n\'est pas valide.'),
            'checkOut.after' => __('La date de départ doit être après la date d\'arrivée.'),
            'guests.required' => __('Indiquez le nombre de personnes.'),
            'guests.min' => __('Il faut au moins une personne.'),
            'guests.max' => __('Ce logement accueille au maximum :max personnes.'),
        ];
    }
}
