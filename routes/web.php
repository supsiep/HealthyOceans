<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ThankYouController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\JoinActionController;
use App\Http\Controllers\ThankYouController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\CampaignParticipantController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/campaigns/{campaign}/join', [JoinActionController::class, 'show'])->name('campaigns.join');
Route::get('/thank-you', [ThankYouController::class, 'show'])->name('thank-you');

// ========================================
// PUBLIC ROUTES
// ========================================

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile/actions', [ProfileController::class, 'actions'])->name('profile.actions');
});
// Homepage
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Thank you page
Route::get('/thank-you', [ThankYouController::class, 'show'])
    ->name('thank-you');
Route::get('/donate', function (){
    return view('donate');
})->name('donate');

Route::post('/donate', [DonationController::class, 'store'])
    ->name('donations.store');

require __DIR__.'/auth.php';

// Show all campaigns
Route::get('/campaigns', [CampaignController::class, 'index'])
    ->name('campaigns.index');

// Show campaign details
Route::get('/campaigns/{campaign}', [CampaignController::class, 'show'])
    ->whereNumber('campaign')
    ->name('campaigns.show');


// ========================================
// AUTHENTICATED ROUTES
// ========================================

Route::middleware('auth')->group(function () {

    // ------------------------------------
    // DASHBOARD
    // ------------------------------------

    Route::get('/dashboard', function () {
        return view('dashboard');
    })
        ->middleware('verified')
        ->name('dashboard');


    // ------------------------------------
    // PROFILE
    // ------------------------------------

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    // ------------------------------------
    // CAMPAIGNS
    // ------------------------------------

    // Create a new campaign
    Route::get('/campaigns/create', [CampaignController::class, 'create'])
        ->name('campaigns.create');

    // Store a new campaign
    Route::post('/campaigns', [CampaignController::class, 'store'])
        ->name('campaigns.store');

    // Edit an existing campaign
    Route::get('/campaigns/{campaign}/edit', [CampaignController::class, 'edit'])
        ->whereNumber('campaign')
        ->name('campaigns.edit');

    // Submit an edited campaign for review
    Route::put('/campaigns/{campaign}', [CampaignController::class, 'update'])
        ->whereNumber('campaign')
        ->name('campaigns.update');

    // Remove a campaign
    Route::delete('/campaigns/{campaign}', [CampaignController::class, 'destroy'])
        ->whereNumber('campaign')
        ->name('campaigns.destroy');


    // ------------------------------------
    // CAMPAIGN PARTICIPATION
    // ------------------------------------

    // Join a campaign
    Route::post('/campaigns/{campaign}/participants', [CampaignParticipantController::class, 'store'])
        ->whereNumber('campaign')
        ->name('campaigns.participants.store');

    // Leave a campaign
    Route::delete('/campaigns/{campaign}/participants/{participant}', [CampaignParticipantController::class, 'destroy'])
        ->whereNumber('campaign')
        ->whereNumber('participant')
        ->name('campaigns.participants.destroy');


    // ------------------------------------
    // CAMPAIGN VERSION APPROVAL
    // ------------------------------------

    // Show campaigns waiting for approval
    Route::get('/admin/campaign-versions/pending', [CampaignController::class, 'pendingVersions'])
        ->name('admin.campaigns.pending');

    // Approve a campaign version
    Route::post('/admin/campaign-versions/{version}/approve', [CampaignController::class, 'approveVersion'])
        ->whereNumber('version')
        ->name('admin.campaign-versions.approve');

    // Reject a campaign version
    Route::post('/admin/campaign-versions/{version}/reject', [CampaignController::class, 'rejectVersion'])
        ->whereNumber('version')
        ->name('admin.campaign-versions.reject');

});


// ========================================
// BREEZE AUTHENTICATION ROUTES
// ========================================

require __DIR__ . '/auth.php';
