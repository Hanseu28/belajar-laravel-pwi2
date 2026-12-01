<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SapaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\CategoryController;

// Route Mahasiswa
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

// Route Sapa
Route::get('/sapa', [SapaController::class, 'index']);

// Route Beranda
Route::get('/', function () {
    return view('pages.beranda');
});

// Route About
Route::get('/about', function () {
    return view('pages.about', [
        'nama' => 'Anthony Hans Kirana Putra',
        'kelas' => 'D4SM-48-04',
        'nim' => '707082400130',
    ]);
});

// Route Latihan
Route::get('/latihan', function () {
    $matakuliah = [
        'Pemrograman Web',
        'Basis Data',
        'UI/UX'
    ];

    return view('pages.latihan', [
        'matakuliah' => $matakuliah
    ]);
});

// Route Contact
Route::view('/contact', 'pages.contact');

// Route Product
Route::get('/product', [ProductController::class, 'index']);
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);
Route::post('/product', [ProductController::class, 'store']);

// menampilkan detail data produk berdasarkan id tertentu
Route::get('/product/{id}', [ProductController::class, 'show']);

// menampilkan halaman form untuk merubah data
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);

// menyimpan data yang sudah dirubah pada form edit data
Route::put('/product/{id}', [ProductController::class, 'update']);

// menghapus data berdasarkan id yang kita pilih
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

// membuat routing menggunakan resource controller untuk kategori produk
Route::resource('/category', CategoryController::class);