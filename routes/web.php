<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ThankYouController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\JoinActionController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/campaigns/{campaign}/join', [JoinActionController::class, 'show'])->name('campaigns.join');
Route::get('/thank-you', [ThankYouController::class, 'show'])->name('thank-you');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/contact', [\App\Http\Controllers\ContactController::class, 'show'])
    ->name('contact.show');

Route::view('/about', 'about')->name('about');
Route::view('/faq', 'faq')->name('faq');
Route::get('/donate', function (){
    return view('donate');
})->name('donate');

Route::post('/donate', [DonationController::class, 'store'])
    ->name('donations.store');

require __DIR__.'/auth.php';

//Campaign routes
Route::get('/campaigns', [\App\Http\Controllers\CampaignController::class, 'index'])
    ->name('campaigns.index');

Route::middleware('auth')->group(function () {
    Route::get('/campaigns/create', [\App\Http\Controllers\CampaignController::class, 'create'])
        ->name('campaigns.create');

    Route::post('/campaigns', [\App\Http\Controllers\CampaignController::class, 'store'])
        ->name('campaigns.store');
});
Route::get('/campaigns/{campaign}', [\App\Http\Controllers\CampaignController::class, 'show'])
    ->whereNumber('campaign')
    ->name('campaigns.show');

require __DIR__ . '/auth.php';
