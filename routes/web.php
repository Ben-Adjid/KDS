<?php

use App\Http\Controllers\PagesPubliquesController;
use Illuminate\Support\Facades\Route;

// Pages publiques de la version 1 (cahier §4.3 et §5).
Route::controller(PagesPubliquesController::class)->group(function () {
    Route::get('/', 'accueil')->name('accueil');
    Route::get('/services', 'services')->name('services');
    Route::get('/services/{slug}', 'service')->name('services.show')->where('slug', '[a-z0-9-]+');
    Route::get('/tarifs', 'tarifs')->name('tarifs');
    Route::get('/realisations', 'realisations')->name('realisations');
    Route::get('/temoignages', 'temoignages')->name('temoignages');
    Route::get('/faq', 'faq')->name('faq');
    Route::get('/a-propos', 'aPropos')->name('a-propos');
    Route::get('/contact', 'contact')->name('contact');
});

Route::view('/mentions-legales', 'pages.mentions-legales')->name('mentions-legales');
Route::view('/confidentialite', 'pages.confidentialite')->name('confidentialite');
Route::view('/conditions', 'pages.conditions')->name('conditions');
