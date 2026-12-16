<?php

use App\Http\Controllers\Admin\CampaignVersionController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\CampaignParticipantController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JoinActionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ThankYouController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/thank-you', [ThankYouController::class, 'show'])->name('thank-you');

Route::view('/donate', 'donate')->name('donate');
Route::post('/donate', [DonationController::class, 'store'])->name('donations.store');

Route::get('/contact', [\App\Http\Controllers\ContactController::class, 'show'])
    ->name('contact.show');

Route::view('/about', 'about')->name('about');
Route::view('/faq', 'faq')->name('faq');
// Homepage
Route::get('/', [HomeController::class, 'index'])
    ->name('home');
/*
|--------------------------------------------------------------------------
| Campaigns
|--------------------------------------------------------------------------
| The authenticated routes are registered first on purpose: they include
| /campaigns/create, which must not be matched by /campaigns/{campaign}.
*/

Route::resource('campaigns', CampaignController::class)
    ->except(['index', 'show'])
    ->middleware('auth');

Route::resource('campaigns', CampaignController::class)
    ->only(['index', 'show']);

/*
|--------------------------------------------------------------------------
| Authenticated routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')
        ->middleware('verified')
        ->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile/actions', [ProfileController::class, 'actions'])->name('profile.actions');

    // Join page of a campaign
    Route::get('/campaigns/{campaign}/join', [JoinActionController::class, 'show'])
        ->whereNumber('campaign')
        ->name('campaigns.join');

    // Joining and leaving a campaign
    Route::resource('campaigns.participants', CampaignParticipantController::class)
        ->only(['store', 'destroy']);
});

/*
|--------------------------------------------------------------------------
| Administrator routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'can:review-campaigns'])
    ->prefix('admin/campaign-versions')
    ->controller(CampaignVersionController::class)
    ->group(function () {
        Route::get('pending', 'pending')
            ->name('admin.campaigns.pending');

        Route::post('{version}/approve', 'approve')
            ->whereNumber('version')
            ->name('admin.campaign-versions.approve');

        Route::post('{version}/reject', 'reject')
            ->whereNumber('version')
            ->name('admin.campaign-versions.reject');
    });

/*
|--------------------------------------------------------------------------
| Breeze authentication routes
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
