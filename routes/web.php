<?php

use App\Models\Product;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SapaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/beranda', function () {
    return view('pages.beranda');
});

Route::get('/hello', function () {
    return view('pages.hello');
});

Route::get('/profile', function () {
    return view('pages.profile');
});

Route::get('/profile2', function () {
    return view('pages.profile2');
});

Route::get('home', function () {
    return view('pages.home');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama' => 'Zidane Hikmal Akbar Ramadhan',
        'kelas' => 'BD4SM-48-04',
        'nim' => '707082400021',
    ]);
});

Route::get('/sapa', [SapaController::class, 'index']);

Route::view('/contact', 'pages.contact');

// Untuk soal no.2 - Latihan
Route::get('/latihan', function () {
    $matakuliah = ['Pemrograman Web', 'Basis Data', 'UI/UX'];
    return view('pages.latihan', ['matakuliah' => $matakuliah]);
});

Route::get('/product', [ProductController::class, 'index']);
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);
Route::post('/product', [ProductController::class, 'store']);
Route::get('/product/{id}', [ProductController::class, 'show']);

Route::get('/product/{id}/edit', [ProductController::class, 'edit']);
Route::put('/product/{id}', [ProductController::class, 'update']);
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

Route::resource('/category', CategoryController::class);