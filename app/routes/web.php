<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InterestedItemController;

use App\Http\Controllers\ContactController;
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');

// Products Routes
Route::resource('products', ProductController::class)->middleware('auth');
Route::get('products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('products/{id}', [ProductController::class, 'update'])->name('products.update');
Route::delete('products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products/create', [ProductController::class, 'store'])->name('products.store');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/my-listings', [ProductController::class, 'myListings'])->name('products.myListings')->middleware('auth');

// Public Routes
Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
})->name('about');

// Authenticated Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Interested Items Routes
    Route::get('/interested', [InterestedItemController::class, 'index'])->name('interested.index'); // <-- ADD THIS LINE
    Route::get('/interested-items', [InterestedItemController::class, 'index'])->name('interested-items.index');
    Route::post('/interested-items/{product}', [InterestedItemController::class, 'store'])->name('interested-items.store');
    Route::delete('/interested-items/{product}', [InterestedItemController::class, 'destroy'])->name('interested-items.destroy');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::put('/profile/whatsapp', [ProfileController::class, 'updateWhatsapp'])->name('profile.update-whatsapp');
});

require __DIR__.'/auth.php';
