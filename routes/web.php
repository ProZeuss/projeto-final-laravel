<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard'); // Dashboard do Cliente

Route::get('/seller/dashboard', function () {
    return view('seller.dashboard'); // Crie esta view
})->middleware(['auth', 'verified'])->name('seller.dashboard'); // Dashboard do Vendedor

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rotas para o CRUD de Produtos
    Route::middleware('is_seller')->group(function () {
        Route::resource('products', ProductController::class);
    });
});

require __DIR__.'/auth.php';
