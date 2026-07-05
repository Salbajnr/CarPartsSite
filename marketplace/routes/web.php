<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DealerController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\SellController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('listings.index'))->name('home');

Route::get('/car-parts',           [ListingController::class, 'index'])->name('listings.index');
Route::get('/car-parts/{listing}', [ListingController::class, 'show'])->name('listings.show');

Route::get('/dealers',         [DealerController::class, 'index'])->name('dealers.index');
Route::get('/dealer/{dealer}', [DealerController::class, 'show'])->name('dealers.show');

Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/sell',  [SellController::class, 'index'])->name('sell.index');
    Route::post('/sell', [SellController::class, 'store'])->name('sell.store');

    Route::get('/account', [DashboardController::class, 'index'])->name('account.index');

    Route::get('/account/listings/{listing}/edit',     [SellController::class, 'edit'])->name('sell.edit');
    Route::put('/account/listings/{listing}',          [SellController::class, 'update'])->name('sell.update');
    Route::delete('/account/listings/{listing}',       [SellController::class, 'destroy'])->name('sell.destroy');
    Route::patch('/account/listings/{listing}/toggle', [SellController::class, 'toggleStatus'])->name('sell.toggle');

    Route::post('/favorites/{listing}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::post('/car-parts/{listing}/message', [MessageController::class, 'store'])->name('messages.store');
});
