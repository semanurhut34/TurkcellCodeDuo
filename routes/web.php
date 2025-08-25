<?php

use App\Http\Controllers\KullaniciController;
use App\Http\Controllers\PaketController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    $kullanicilar = \App\Models\Kullanici::all();
    return view('login', compact('kullanicilar'));
});

Route::get('/profile', [KullaniciController::class, 'listele'])->name('profile');

// Paket routes

Route::get('/paketler/{id}', [PaketController::class, 'paket'])->name('paketler');
Route::post('/paket-degistir', [PaketController::class, 'degistir'])->name('paket.degistir');
