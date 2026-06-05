<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/requirements', [App\Http\Controllers\FrontendController::class, 'requirements'])->name('requirements');
Route::get('/products', [App\Http\Controllers\FrontendController::class, 'products'])->name('products');
Route::get('/contact_us', [App\Http\Controllers\FrontendController::class, 'contact_us'])->name('contact_us');
Route::get('/privacy', [App\Http\Controllers\FrontendController::class, 'privacy'])->name('privacy');
Route::get('/terms_of_use', [App\Http\Controllers\FrontendController::class, 'terms_of_use'])->name('terms_of_use');