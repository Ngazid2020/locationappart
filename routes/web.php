<?php

use App\Livewire\ContactPage;
use App\Livewire\HomePage;
use App\Livewire\PropertyIndex;
use App\Livewire\PropertyShow;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class);
Route::get('/logements', PropertyIndex::class)->name('properties.index');
Route::get('/propriete/{slug}', PropertyShow::class)->name('property.show');
Route::get('/contact', ContactPage::class)->name('contact');
