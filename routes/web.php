<?php

use App\Http\Controllers\FavoritController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KomentarController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\SukaController;
use Illuminate\Support\Facades\Route;

// halaman utama
Route::get('/', function () {
    return view('welcome');
});
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('reseps', ResepController::class);
});


Route::resource('user', UserController::class);
Route::resource('kategori', KategoriController::class);
Route::resource('resep', ResepController::class);
Route::post('/rating', [RatingController::class, 'store'])
    ->name('rating.store');
Route::post('/suka', [SukaController::class, 'store'])
    ->name('suka.store');
Route::post('/komentar', [KomentarController::class, 'store'])
    ->name('komentar.store');
Route::post('/favorit', [FavoritController::class, 'store'])
    ->name('favorit.store');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
