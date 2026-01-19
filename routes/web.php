<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

/*
|-------------------------------------------------
| PUBLIC ROUTE
|-------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|-------------------------------------------------
| AUTHENTICATED USER ROUTES
|-------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard (Products page)
    Route::get('/dashboard', [ProductController::class, 'index'])
        ->name('dashboard');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart');

    Route::post('/cart/add/{id}', [CartController::class, 'add'])
        ->name('cart.add');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])
        ->name('wishlist');

    Route::post('/wishlist/add/{id}', [WishlistController::class, 'add'])
        ->name('wishlist.add');

    // Checkout (Cash on Delivery)
    Route::get('/checkout', function () {
        return view('checkout');
    })->name('checkout');

    /*
    |---------------------------------------------
    | PROFILE (Breeze default – REQUIRED)
    |---------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|-------------------------------------------------
| AUTH ROUTES (Breeze)
|-------------------------------------------------
*/
require __DIR__.'/auth.php';
