<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AnnonceController;
use App\Http\Controllers\CreditController;
use App\Http\Controllers\MesAnnoncesController;
use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/annonces', [AnnonceController::class, 'index'])->name('annonces.index');
    Route::get('/annonces/nouvelle', [AnnonceController::class, 'create'])->name('annonces.create');

    Route::get('/mes-annonces', [MesAnnoncesController::class, 'index'])->name('mes-annonces.index');
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/credits', [CreditController::class, 'index'])->name('credits.index');

    


});

require __DIR__.'/auth.php';
