<?php

use App\Support\Localization;

if (! function_exists('localized_route')) {
    /**
     * URL d'une page publique dans la langue courante (ou celle demandée).
     *
     * localized_route('contact')            => /contact ou /en/contact
     * localized_route('contact', [], 'en')  => /en/contact
     */
    function localized_route(string $name, mixed $parameters = [], ?string $locale = null): string
    {
        return Localization::route($name, $parameters, $locale);
    }
}

if (! function_exists('format_price')) {
    /**
     * Prix au format de la langue courante : « 1 250 € » ou « €1,250 ».
     */
    function format_price(float|int|string|null $amount): string
    {
        return Localization::price($amount);
    }
}
