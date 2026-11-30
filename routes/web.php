<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::middleware('auth')->group(function () {

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Links routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
    Route::get('/admin', [DashboardController::class, 'admin'])->name('admin');
    Route::get('/loan', [DashboardController::class, 'loan'])->name('loan');
    Route::get('/return', [DashboardController::class, 'return'])->name('return');
    Route::get('/loss', [DashboardController::class, 'loss'])->name('loss');
    // Customer routes

    // Admin routes
    Route::post('/loan', [AdminController::class, 'store'])->name('loan.store');
    Route::post('/return', [AdminController::class, 'return'])->name('loan.return');
    Route::post('/loss', [AdminController::class, 'loss'])->name('loan.loss');
});

require __DIR__.'/auth.php';
