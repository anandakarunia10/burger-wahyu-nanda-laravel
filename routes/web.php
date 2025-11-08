<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    // KARENA INI ADALAH ROUTE WEB, ANDA HARUS MENGEMBALIKAN VIEW FORM LOGIN.
    // Jika Anda belum punya view, Anda bisa menggunakan view('auth.login')
    return view('welcome'); 
})->name('login'); // <--- NAMA INI SANGAT PENTING

Route::get('/register', function () {
    // Asumsi Anda akan menampilkan halaman welcome/register di sini
    return view('welcome'); 
})->name('register'); // PENTING: Nama 'register'

Route::get('products',[ProductController::class, 'index'])->name('products.index');