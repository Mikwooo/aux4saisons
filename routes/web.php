<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Routes publiques du site
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('accueil');
Route::get('/produits', [ProductController::class, 'index'])->name('produits.index');
Route::get('/panier-du-jour', [ReservationController::class, 'show'])->name('panier.show');
Route::post('/panier-du-jour', [ReservationController::class, 'store'])->name('reservation.store');
Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/promotions', [PromotionController::class, 'index'])->name('promotions.index');
Route::get('/reservation/confirmer/{token}', [App\Http\Controllers\ReservationController::class, 'confirm'])->name('reservation.confirm');

Route::view('/qui-sommes-nous', 'pages.qui-sommes-nous')->name('qui-sommes-nous');
Route::view('/mentions-legales', 'pages.mentions-legales')->name('mentions-legales');
Route::view('/politique-confidentialite', 'pages.politique-confidentialite')->name('politique-confidentialite');
Route::view('/conditions-reservation', 'pages.conditions-reservation')->name('conditions-reservation');

/*
|--------------------------------------------------------------------------
| Espace client connecté (Breeze)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
