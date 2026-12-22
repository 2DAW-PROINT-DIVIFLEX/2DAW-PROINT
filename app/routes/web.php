<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GrupoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/principal', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('principal');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('grupos', GrupoController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
