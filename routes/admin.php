<?php
// Fichier: routes/admin.php

use Illuminate\Support\Facades\Route;

// Import des contrôleurs de l'administration
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\InitiationController;
use App\Http\Controllers\Admin\GuidanceController;
use App\Http\Controllers\Admin\VisitController;
use App\Http\Controllers\Admin\DonationController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductCategoryController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AlbumController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\LoginLogController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\StaticPageController;
use App\Http\Controllers\Admin\NewsletterCampaignController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\SystemController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PageController as CmsPageController;
use App\Http\Controllers\Admin\NewsletterSubscriberController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Toutes les routes définies ici auront le préfixe `/admin`, le nommage
| `admin.` et nécessiteront que l'utilisateur soit authentifié.
|
*/

// Le groupe middleware 'auth' protège toutes les routes de l'administration.
Route::middleware(['auth'])->group(function () {

    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });
    
    // --- DASHBOARD ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- GESTION DES FORMULAIRES PUBLICS (réservé aux administrateurs) ---
    Route::middleware('role:admin')->group(function () {
        Route::get('/contact-messages', [ContactMessageController::class, 'index'])->name('contacts.index');
        Route::get('/contact-messages/{message}', [ContactMessageController::class, 'show'])->name('contacts.show');
        Route::delete('/contact-messages/{message}', [ContactMessageController::class, 'destroy'])->name('contacts.destroy');

        Route::get('/initiation-requests', [InitiationController::class, 'index'])->name('initiations.index');
        Route::get('/initiation-requests/{initiation}', [InitiationController::class, 'show'])->name('initiations.show');
        Route::delete('/initiation-requests/{initiation}', [InitiationController::class, 'destroy'])->name('initiations.destroy');

        Route::get('/guidance-requests', [GuidanceController::class, 'index'])->name('guidance.index');
        Route::get('/guidance-requests/{guidanceRequest}', [GuidanceController::class, 'show'])->name('guidance.show');
        Route::delete('/guidance-requests/{guidanceRequest}', [GuidanceController::class, 'destroy'])->name('guidance.destroy');

        Route::get('/visit-requests', [VisitController::class, 'index'])->name('visits.index');
        Route::get('/visit-requests/{visitRequest}', [VisitController::class, 'show'])->name('visits.show');
        Route::delete('/visit-requests/{visitRequest}', [VisitController::class, 'destroy'])->name('visits.destroy');

        Route::get('/donations', [DonationController::class, 'index'])->name('donations.index');
        Route::delete('/donations/{donation}', [DonationController::class, 'destroy'])->name('donations.destroy');
    

        // Statuts et exports CSV des demandes
        Route::post('leads/{type}/{id}/status', [LeadController::class, 'updateStatus'])->whereNumber('id')->name('leads.status');
        Route::get('leads/{type}/export', [LeadController::class, 'export'])->name('leads.export');

        // Newsletter
        Route::get('newsletter', [NewsletterSubscriberController::class, 'index'])->name('newsletter.index');
        Route::get('newsletter/export', [NewsletterSubscriberController::class, 'export'])->name('newsletter.export');
        Route::resource('campaigns', NewsletterCampaignController::class)->except(['show']);
        Route::post('campaigns/{campaign}/test', [NewsletterCampaignController::class, 'test'])->middleware('throttle:10,1')->name('campaigns.test');
        Route::post('campaigns/{campaign}/send', [NewsletterCampaignController::class, 'send'])->name('campaigns.send');
        Route::post('campaigns/{campaign}/cancel', [NewsletterCampaignController::class, 'cancel'])->name('campaigns.cancel');
        Route::delete('newsletter/{subscriber}', [NewsletterSubscriberController::class, 'destroy'])->name('newsletter.destroy');
    });

    // --- GESTION DU CONTENU ---
    
    // CRUD pour les Actualités (Posts)
    Route::resource('posts', PostController::class); 
    
    // CRUD pour les Catégories d'actualités
    Route::resource('categories', CategoryController::class)->except(['show']);
    
    // CRUD pour la Boutique
    Route::resource('product-categories', ProductCategoryController::class)->except(['show']);
    Route::resource('products', ProductController::class)->except(['show']);

    // Médiathèque (images, PDF, vidéos) et pages libres
    Route::get('media', [MediaController::class, 'index'])->name('media.index');
    Route::post('media', [MediaController::class, 'store'])->name('media.store');
    Route::put('media/{media}', [MediaController::class, 'update'])->name('media.update');
    Route::delete('media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');
    Route::resource('cms-pages', CmsPageController::class)->except(['show']);

    // Textes et SEO des pages d'origine
    Route::get('static-pages', [StaticPageController::class, 'index'])->name('static-pages.index');
    Route::get('static-pages/{key}/edit', [StaticPageController::class, 'edit'])->name('static-pages.edit');
    Route::get('static-pages/{key}/import', [StaticPageController::class, 'import'])->name('static-pages.import');
    Route::put('static-pages/{key}', [StaticPageController::class, 'update'])->name('static-pages.update');
    Route::delete('static-pages/{key}', [StaticPageController::class, 'destroy'])->name('static-pages.destroy');

    // --- RÉGLAGES ---
    Route::middleware('role:admin')->group(function () {
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'store'])->name('settings.store');
    });

    // Réservé au super-administrateur
    Route::middleware('role:super-admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('login-logs', [LoginLogController::class, 'index'])->name('login-logs.index');

        // Sécurité et maintenance
        Route::get('activity', [ActivityLogController::class, 'index'])->name('activity.index');
        Route::get('backups', [BackupController::class, 'index'])->name('backups.index');
        Route::post('backups/run', [BackupController::class, 'run'])->middleware('throttle:3,1')->name('backups.run');
        Route::get('backups/{file}', [BackupController::class, 'download'])->name('backups.download');
        Route::delete('backups/{file}', [BackupController::class, 'destroy'])->name('backups.destroy');
        Route::get('system', [SystemController::class, 'index'])->name('system.index');
    });

    Route::resource('albums', AlbumController::class);
    Route::get('albums/{album}/photos', [PhotoController::class, 'index'])->name('photos.index');
    Route::post('albums/{album}/photos', [PhotoController::class, 'store'])->name('photos.store');
    Route::delete('photos/{photo}', [PhotoController::class, 'destroy'])->name('photos.destroy');

    Route::middleware('role:admin')->group(function () {
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/update-status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    });


});