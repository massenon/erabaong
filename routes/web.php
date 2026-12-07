<?php
// Fichier: routes/web.php

use Illuminate\Support\Facades\Route;

// Contrôleurs pour l'affichage des pages publiques
use App\Http\Controllers\PageController;

// Contrôleurs pour le traitement des formulaires du site public
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\GuidanceController;
use App\Http\Controllers\InitiationController;
use App\Http\Controllers\VisitController;

// Contrôleurs pour la logique de la boutique
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

// Contrôleurs pour la logique de Breeze
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Ici sont enregistrées toutes les routes accessibles au public pour le site ERABA.
|
*/
Route::post('/track/click', [\App\Http\Controllers\TrackController::class, 'click'])->middleware('throttle:60,1')->name('track.click');

Route::get('/sitemap.xml', \App\Http\Controllers\SitemapController::class)->name('sitemap');

Route::middleware(['track_visit', 'static_override'])->group(function () {
// === ROUTES PUBLIQUES PRINCIPALES ===
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware(['throttle:5,1', 'honeypot'])->name('contact.store');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');

// === ROUTES POUR LES ACTUALITÉS (BLOG) ===
Route::get('/actualites', [PageController::class, 'actualites'])->name('actualites');
Route::get('/actualites/{post:slug}', [PageController::class, 'showPost'])->name('posts.show');

// === ROUTES POUR LA BOUTIQUE ===
Route::get('/boutique', [PageController::class, 'boutique'])->name('boutique');
Route::get('/produit/{product:slug}', [PageController::class, 'showProduct'])->name('products.show');

// ---- Gestion du Panier & Commande ----
Route::post('/panier/ajouter', [CartController::class, 'add'])->name('cart.add');
Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
Route::post('/panier/mettre-a-jour', [CartController::class, 'update'])->name('cart.update');
Route::post('/panier/supprimer', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/commande', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/commande', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
Route::get('/commande/succes/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/paiement/callback', [CheckoutController::class, 'callback'])->name('checkout.callback');

// === GROUPES DE ROUTES POUR L'ORGANISATION ===
Route::prefix('a-propos')->name('a-propos.')->group(function () {
    Route::get('/notre-mission', [PageController::class, 'mission'])->name('mission');
    Route::get('/notre-histoire', [PageController::class, 'histoire'])->name('histoire');
    Route::get('/le-guide-edomahoussi', [PageController::class, 'guide'])->name('guide');
    Route::get('/le-sanctuaire-soclogbo', [PageController::class, 'sanctuaire'])->name('sanctuaire');
    Route::get('/temoignages', [PageController::class, 'temoignages'])->name('temoignages');
    Route::get('/galerie', [PageController::class, 'galerie'])->name('galerie');
});

Route::prefix('enseignements')->name('enseignements.')->group(function () {
    Route::get('/les-principes', [PageController::class, 'principes'])->name('principes');
    Route::get('/guidance-spirituelle', [PageController::class, 'guidance'])->name('guidance');
    Route::post('/guidance-spirituelle', [GuidanceController::class, 'store'])->middleware(['throttle:5,1', 'honeypot'])->name('guidance.store');
    Route::get('/consultation-personnelle', [PageController::class, 'consultation'])->name('consultation');
    Route::get('/bain-de-purification', [PageController::class, 'bainDePurification'])->name('bain-de-purification');
    Route::get('/rituels-de-benediction', [PageController::class, 'rituelsDeBenediction'])->name('rituels-de-benediction');
    Route::get('/desenvoutement', [PageController::class, 'desenvoutement'])->name('desenvoutement');
    Route::get('/les-16-principes-de-mahou', [PageController::class, 'les16Principes'])->name('les-16-principes');
    Route::get('/le-vodoun-parole-vivante', [PageController::class, 'vodounParoleVivante'])->name('vodoun-parole-vivante');
    Route::get('/creer-son-paradis-sur-terre', [PageController::class, 'creerSonParadis'])->name('creer-son-paradis');
});

Route::prefix('nous-soutenir')->name('soutenir.')->group(function () {
    Route::get('/faire-un-don', [PageController::class, 'don'])->name('don');
    Route::post('/faire-un-don', [DonationController::class, 'store'])->middleware(['throttle:10,1', 'honeypot'])->name('donations.store');
    Route::get('/devenir-initie', [PageController::class, 'initie'])->name('initie');
    Route::post('/devenir-initie', [InitiationController::class, 'store'])->middleware(['throttle:5,1', 'honeypot'])->name('initie.store');
    Route::get('/organiser-une-visite', [PageController::class, 'visite'])->name('visite');
    Route::post('/visiter-sanctuaire', [VisitController::class, 'store'])->middleware(['throttle:5,1', 'honeypot'])->name('visits.store');
});

Route::post('/newsletter', [\App\Http\Controllers\NewsletterController::class, 'subscribe'])->middleware(['throttle:5,1', 'honeypot'])->name('newsletter.subscribe');
Route::get('/newsletter/desinscription/{token}', [\App\Http\Controllers\NewsletterController::class, 'unsubscribe'])->middleware('throttle:20,1')->name('newsletter.unsubscribe');

Route::get('/page/{page:slug}', [PageController::class, 'cmsPage'])->name('cms.page');

Route::get('/mentions-legales', [PageController::class, 'mentions'])->name('legal.mentions');
Route::get('/politique-de-confidentialite', [PageController::class, 'confidentialite'])->name('legal.confidentialite');
Route::get('/plan-du-site', [PageController::class, 'planSite'])->name('legal.plan-site');

});

// === ROUTES D'AUTHENTIFICATION (GÉRÉES PAR BREEZE) ===
Route::get('/dashboard', function () {
    // On redirige vers l'URL explicite, pas le nom de la route.
    return redirect('/admin/dashboard'); 
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Cette ligne est essentielle pour que les routes de login, register, etc. fonctionnent.
require __DIR__.'/auth.php';