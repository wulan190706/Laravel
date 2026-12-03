<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama'=> 'Sendy Prayogo',
        'kelas'=> 'TSM-00',
        'nim' => '0123456789',
    ]);
});

Route::view('/contact', 'pages.contact');

// satu controller bisa memiliki beberapa method (perintah)

//untuk menampilkan data dari database
Route::get('/product', [ProductController::class, 'index']); 

//menampilkan halaman form insert data
Route::get('/product/addProduct', [ProductController::class, 'addProduct']); 

//memasukan data dari form yang diisikan ke dalam database 
Route::post('/product', [ProductController::class, 'store']);

//menampilkan halaman detail produk berdasarkan id
Route::get('/product/{id}', [ProductController::class, 'show']);

//menampilkan halaman form edit produk berdasarkan id
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);

//mengupdate data produk berdasarkan id
Route::put('/product/{id}', [ProductController::class, 'update']);

//menghapus data produk berdasarkan id
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

//menampilkan dan mengelola resource kategori produk
Route::resource('/category', CategoryController::class);

