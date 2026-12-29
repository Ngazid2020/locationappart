<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Accroche et description par défaut
    |--------------------------------------------------------------------------
    |
    | Utilisées quand une page ne fournit pas sa propre description.
    | La description apparaît sous le titre dans les résultats Google
    | (idéalement 120 à 160 caractères).
    |
    */

    'tagline' => env('SEO_TAGLINE', 'Location de vacances en direct'),

    'description' => env(
        'SEO_DESCRIPTION',
        'Réservez votre location de vacances en direct auprès du propriétaire : logements soigneusement équipés, disponibilités en temps réel et réponse rapide.'
    ),

    /*
    |--------------------------------------------------------------------------
    | Vérification Google Search Console
    |--------------------------------------------------------------------------
    |
    | Code fourni par Search Console (méthode « Balise HTML »).
    | Laisser vide si la propriété est vérifiée par DNS.
    |
    */

    'google_site_verification' => env('GOOGLE_SITE_VERIFICATION'),

];
