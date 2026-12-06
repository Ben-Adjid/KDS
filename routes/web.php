<?php

use Illuminate\Support\Facades\Route;

// Pages publiques : construites en phase 2 (section 5 du cahier).
Route::view('/', 'accueil')->name('accueil');
