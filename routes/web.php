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

// User Dashboard
Route::middleware(['auth'])->group(function () {
    Route::get('/formations', [\App\Http\Controllers\User\DashboardController::class, 'index'])->name('user.dashboard');
    Route::post('/formations/inscrire', [\App\Http\Controllers\User\DashboardController::class, 'store'])->name('user.dashboard.store');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('formations', \App\Http\Controllers\Admin\FormationController::class);
    Route::resource('inscriptions', \App\Http\Controllers\Admin\InscriptionController::class)->only(['index', 'show', 'destroy']);
});

require __DIR__.'/auth.php';