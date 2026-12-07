<?php

use App\Http\Controllers\CommandeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PagesPubliquesController;
use App\Http\Controllers\PlanDuSiteController;
use App\Http\Controllers\TemoignageClientController;
use App\Http\Controllers\ValidationClientController;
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

// Commande et contact (phase 3). Limitation de débit : Q-49 (5 par heure et par adresse).
Route::get('/commander', [CommandeController::class, 'create'])->name('commander');
Route::post('/commander', [CommandeController::class, 'store'])->middleware('throttle:commande')->name('commander.store');
Route::get('/merci', [CommandeController::class, 'merci'])->name('merci');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');

Route::view('/mentions-legales', 'pages.mentions-legales')->name('mentions-legales');
Route::view('/confidentialite', 'pages.confidentialite')->name('confidentialite');
Route::view('/conditions', 'pages.conditions')->name('conditions');

// Référencement (cahier §16) : plan du site.
Route::get('/sitemap.xml', PlanDuSiteController::class)->name('sitemap');

// Témoignage client via lien personnel (un lien par commande, jeton uuid, limité comme le contact).
Route::get('/temoignage/merci', [TemoignageClientController::class, 'merci'])->name('temoignage.merci');
Route::get('/temoignage/{jeton}', [TemoignageClientController::class, 'create'])
    ->where('jeton', '[0-9a-f\-]{36}')->name('temoignage.create');
Route::post('/temoignage/{jeton}', [TemoignageClientController::class, 'store'])
    ->where('jeton', '[0-9a-f\-]{36}')->middleware('throttle:contact')->name('temoignage.store');

// Validation du travail par le client (suivi V1) : lien personnel, commentaire obligatoire.
Route::get('/validation/{jeton}', [ValidationClientController::class, 'show'])
    ->where('jeton', '[0-9a-f\-]{36}')->name('validation.show');
Route::post('/validation/{jeton}', [ValidationClientController::class, 'store'])
    ->where('jeton', '[0-9a-f\-]{36}')->middleware('throttle:contact')->name('validation.store');
Route::get('/validation/{jeton}/apercu/{page}', [ValidationClientController::class, 'apercu'])
    ->where(['jeton' => '[0-9a-f\-]{36}', 'page' => '[0-9]{1,2}'])->name('validation.apercu');
Route::get('/validation/{jeton}/telechargement', [ValidationClientController::class, 'telecharger'])
    ->where('jeton', '[0-9a-f\-]{36}')->name('validation.telechargement');
Route::post('/validation/{jeton}/correction', [ValidationClientController::class, 'corriger'])
    ->where('jeton', '[0-9a-f\-]{36}')->middleware('throttle:contact')->name('validation.correction');
Route::post('/validation/{jeton}/signalement', [ValidationClientController::class, 'signaler'])
    ->where('jeton', '[0-9a-f\-]{36}')->middleware('throttle:contact')->name('validation.signalement');
