<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortalController;

Route::get('/', [PortalController::class, 'home'])->name('home');

// Listing
Route::get('/wisata',   [PortalController::class, 'listWisata'])->name('wisata.index');
Route::get('/homestay', [PortalController::class, 'listHomestay'])->name('homestay.index');
Route::get('/umkm',     [PortalController::class, 'listUmkm'])->name('umkm.index');
Route::get('/bencana',  [PortalController::class, 'listBencana'])->name('bencana.index');

// Detail
Route::get('/wisata/{slug}',   [PortalController::class, 'detailWisata'])->name('wisata.show');
Route::get('/homestay/{slug}', [PortalController::class, 'detailHomestay'])->name('homestay.show');
Route::get('/umkm/{slug}',     [PortalController::class, 'detailUmkm'])->name('umkm.show');
Route::get('/bencana/{slug}',  [PortalController::class, 'detailBencana'])->name('bencana.show');
