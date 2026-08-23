<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Couple\DashboardController as CoupleDashboardController;
use App\Http\Controllers\Couple\EventController;
use App\Http\Controllers\Couple\GalleryController;
use App\Http\Controllers\Couple\GiftAccountController;
use App\Http\Controllers\Couple\GuestController;
use App\Http\Controllers\Couple\ThemeController;
use App\Http\Controllers\Couple\WhatsappTemplateController;
use App\Http\Controllers\Guest\InvitationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Auth Routes (public)
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    });

/*
|--------------------------------------------------------------------------
| Guest Invitation Routes (public — must be defined BEFORE couple dashboard)
|--------------------------------------------------------------------------
*/
Route::prefix('{couple:slug}/invite')
    ->name('invite.')
    ->group(function () {
        Route::get('/', [InvitationController::class, 'show'])->name('show');
    });

/*
|--------------------------------------------------------------------------
| Couple Dashboard Routes (auth-protected)
|--------------------------------------------------------------------------
*/
Route::prefix('{couple:slug}')
    ->name('couple.')
    ->middleware(['auth', 'role:couple', 'couple.owner'])
    ->group(function () {
        // Dashboard overview
        Route::get('/', [CoupleDashboardController::class, 'index'])->name('dashboard');

        // Events (ceremony / reception schedule)
        Route::resource('events', EventController::class)
            ->except(['show']);

        // Gallery (photo uploads)
        Route::get('gallery', [GalleryController::class, 'index'])->name('gallery.index');
        Route::post('gallery', [GalleryController::class, 'store'])->name('gallery.store');
        Route::delete('gallery/{galleryPhoto}', [GalleryController::class, 'destroy'])->name('gallery.destroy');

        // Gift / bank accounts
        Route::resource('gift-accounts', GiftAccountController::class)
            ->except(['show']);

        // Guests management & bulk import
        Route::get('guests/template', [GuestController::class, 'downloadTemplate'])->name('guests.template');
        Route::get('guests/import', [GuestController::class, 'importForm'])->name('guests.import');
        Route::post('guests/import', [GuestController::class, 'import'])->name('guests.import.process');
        Route::get('guests/export', [GuestController::class, 'export'])->name('guests.export');
        Route::resource('guests', GuestController::class)->except(['show']);

        // WhatsApp Message Template Settings
        Route::get('whatsapp-template', [WhatsappTemplateController::class, 'edit'])->name('whatsapp.edit');
        Route::put('whatsapp-template', [WhatsappTemplateController::class, 'update'])->name('whatsapp.update');
        Route::post('whatsapp-template/reset', [WhatsappTemplateController::class, 'reset'])->name('whatsapp.reset');

        // Theme / template picker
        Route::get('theme', [ThemeController::class, 'edit'])->name('theme.edit');
        Route::put('theme', [ThemeController::class, 'update'])->name('theme.update');
    });
