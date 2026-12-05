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

    $pages = [
        'annonces.index'     => ['/annonces', 'Annonces'],
        'annonces.create'    => ['/annonces/nouvelle', 'Nouvelle annonce'],
        'mes-annonces.index' => ['/mes-annonces', 'Mes annonces'],
        'messages.index'     => ['/messages', 'Messages'],
        'credits.index'      => ['/credits', 'Mes crédits'],
    ];

    foreach ($pages as $nom => [$url, $titre]) {
        Route::get($url, fn () => view('home', ['titre' => $titre]))->name($nom);
    }
});

require __DIR__.'/auth.php';
