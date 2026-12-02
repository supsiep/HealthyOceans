<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/actions', function () {
    return view('actions');
})
    -> name('actions');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route::get('/community', function () {
//     return view('community');
// })->middleware(['auth', 'verified'])->name('community');

Route::get('/community', function () {
    return view('community');
})->name('community');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/donate', function (){
    return view('donate');
});

require __DIR__.'/auth.php';
