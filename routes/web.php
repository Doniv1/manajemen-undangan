<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\GiftController;
use App\Http\Controllers\Admin\GuestCategoryController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\InvitationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ScannerController;
use App\Http\Controllers\Admin\WishController;
use App\Http\Controllers\InvitationViewController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Welcome page
Route::get('/', function () {
    return redirect()->route('login');
});

// Public Invitation View
Route::get('/undangan/{slug}', [InvitationViewController::class, 'show'])->name('invitation.show');
Route::get('/undangan/{slug}/{guest}', [InvitationViewController::class, 'showGuest'])->name('invitation.guest');
Route::post('/undangan/{slug}/wish', [InvitationViewController::class, 'submitWish'])->name('invitation.wish');
Route::post('/undangan/{slug}/rsvp', [InvitationViewController::class, 'submitRsvp'])->name('invitation.rsvp');

/*
|--------------------------------------------------------------------------
| Admin Routes (Authenticated)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Invitation (Content Management)
    Route::get('/undangan', [InvitationController::class, 'edit'])->name('invitation.edit');
    Route::put('/undangan', [InvitationController::class, 'update'])->name('invitation.update');

    // Gallery
    Route::resource('gallery', GalleryController::class)->except(['show']);

    // Gifts
    Route::resource('gift', GiftController::class)->except(['show']);

    // Guest Categories
    Route::resource('guest-category', GuestCategoryController::class)->except(['show']);

    // Guests
    Route::resource('guest', GuestController::class);
    Route::post('/guest/import', [GuestController::class, 'import'])->name('guest.import');
    Route::get('/guest/{guest}/qr', [GuestController::class, 'downloadQr'])->name('guest.qr');
    Route::get('/guest/{guest}/print', [GuestController::class, 'printQr'])->name('guest.print');
    Route::post('/guest/print-bulk', [GuestController::class, 'printBulk'])->name('guest.print-bulk');
    Route::post('/guest/broadcast', [GuestController::class, 'broadcast'])->name('guest.broadcast');

    // Wishes
    Route::resource('wish', WishController::class)->only(['index', 'destroy']);
    Route::patch('/wish/{wish}/toggle', [WishController::class, 'toggle'])->name('wish.toggle');

    // Scanner (QR Check-in)
    Route::get('/scanner', [ScannerController::class, 'index'])->name('scanner');
    Route::post('/scanner/checkin', [ScannerController::class, 'checkin'])->name('scanner.checkin');
    Route::get('/scanner/search', [ScannerController::class, 'search'])->name('scanner.search');

    // Reports
    Route::get('/report', [ReportController::class, 'index'])->name('report');
    Route::get('/report/export', [ReportController::class, 'export'])->name('report.export');

    // User Management
    Route::resource('user', \App\Http\Controllers\Admin\UserController::class)
        ->except(['show'])
        ->middleware('admin');
});

/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
