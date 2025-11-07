<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\KategoriController;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('about', function () {
    $biodata = [
        'nama' => 'satria',
        'nim' => 73,
        'prodi' => 'sisfo'
    ];
    return view('pages.about', $biodata);
});

Route::get('about/{id}', function($id){
    return view('pages.detail', [
        'nomer' => $id
    ]);
});

//satu controller banyak method
Route::get('/contact', [ContactController::class, 'index']); //read data
Route::get('/contact/create', [ContactController::class, 'create']); //menampilkan halaman form data
Route::post('/contact',[ContactController::class, 'store']); //mengelola daata yg dikirm dari form data
Route::get('/contact/{id}', [ContactController::class, 'show'])->name('produk.show'); //menampilkan detail data
Route::get('/contact/{id}/edit', [ContactController::class, 'edit']);
Route::put('/contact/{id}', [ContactController::class, 'update']);
Route::delete('/contact/{id}', [ContactController::class, 'destroy']);

Route::resource('kategori',KategoriController::class); //route rseource