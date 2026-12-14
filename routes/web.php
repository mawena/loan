<?php

use App\Http\Controllers\PortierController;
use App\Http\Controllers\SpaController;
use Illuminate\Support\Facades\Route;

// Connexion via Portier (OpenID Connect), 404 si PORTIER_ACTIF=false
Route::get('auth/portier', [PortierController::class, 'depart'])->name('portier.depart');
Route::get('auth/portier/retour', [PortierController::class, 'retour'])->name('portier.retour');

// Pages légales (rendues côté serveur, liées depuis le pied de page)
Route::view('mentions-legales', 'legal.mentions');
Route::view('confidentialite', 'legal.confidentialite');
Route::view('cgu', 'legal.cgu');

// SPA Vue : 200 pour les adresses connues, 404 propre pour le reste (voir SpaController)
Route::get('{any?}', SpaController::class)->where('any', '^(?!api/).*');
