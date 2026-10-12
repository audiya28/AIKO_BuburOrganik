
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('page.home');
});

Route::get('/profil', function () {
    return view('page.profil');
});

Route::get('/layanan', function () {
    return view('page.layanan');
});

// Halaman daftar produk
Route::get('/produk', [ProductController::class, 'index'])
    ->name('produk.index');

// Halaman detail satu produk
Route::get('/produk/{id}', [ProductController::class, 'show'])
    ->name('produk.show');
