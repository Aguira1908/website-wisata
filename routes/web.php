<?php

use App\Http\Controllers\PesananController;
use App\Models\TempatWisata;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    $wisatas = TempatWisata::all();
    return view('app', compact('wisatas'));
})->name('app');

// route detail berdasarkan id
Route::get('/wisata/{id}', function ($id) {
    $wisata = TempatWisata::findOrFail($id);
    return view('wisata-detail', compact('wisata'));
})->name('wisata.detail');

// Route::get('/pesanan/create', [PesananController::class, 'create'])->name('pesanan.create');
// Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');
// Route::get('/pesanan/sukses', [PesananController::class, 'sukses'])->name('pesanan.sukses');
// Route::get('/pesanan/gagal', [PesananController::class, 'gagal'])->name('pesanan.gagal');
// Route::get('/pesanan/create/{id?}', [PesananController::class, 'create'])->name('pesanan.create');
// Route::post('/pesanan/{id?}', [PesananController::class, 'store'])->name('pesanan.store');
// Route::get('/pesanan/sukses', [PesananController::class, 'sukses'])->name('pesanan.sukses');
// Route::get('/pesanan/gagal', [PesananController::class, 'gagal'])->name('pesanan.gagal');

Route::get('/pesanan/create/{id?}', [PesananController::class, 'create'])->name('pesanan.create');
Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');

// success page menerima id pesanan
Route::get('/pesanan/sukses/{id}', [PesananController::class, 'sukses'])->name('pesanan.sukses');

// invoice download
Route::get('/pesanan/{id}/invoice', [PesananController::class, 'invoice'])->name('pesanan.invoice');

// gagal tetap tanpa id (opsional)
Route::get('/pesanan/gagal', [PesananController::class, 'gagal'])->name('pesanan.gagal');
