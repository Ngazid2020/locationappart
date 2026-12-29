<?php

use App\Http\Controllers\SeoController;
use App\Livewire\ContactPage;
use App\Livewire\HomePage;
use App\Livewire\PropertyIndex;
use App\Livewire\PropertyShow;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Pages publiques, dans chaque langue
|--------------------------------------------------------------------------
|
| Français (par défaut) : /, /logements, /propriete/{slug}, /contact
| Anglais               : /en, /en/properties, /en/property/{slug}, /en/contact
|
| Les noms de routes anglaises sont préfixés par « en. » ; utiliser
| App\Support\Localization::route() pour obtenir l'URL dans la langue courante.
|
*/

$publicRoutes = function (array $paths): void {
    Route::get('/', HomePage::class)->name('home');
    Route::get($paths['properties'], PropertyIndex::class)->name('properties.index');
    Route::get($paths['property'].'/{slug}', PropertyShow::class)->name('property.show');
    Route::get($paths['contact'], ContactPage::class)->name('contact');
};

$publicRoutes([
    'properties' => '/logements',
    'property' => '/propriete',
    'contact' => '/contact',
]);

Route::prefix('en')->name('en.')->group(fn () => $publicRoutes([
    'properties' => '/properties',
    'property' => '/property',
    'contact' => '/contact',
]));

// Référencement
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
