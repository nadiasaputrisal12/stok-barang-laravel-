<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\AuthController;




/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::resource('barang', BarangController::class);

Route::post('barang/{barang}/beli', [BarangController::class, 'prosesBeli']);
Route::get('/penjualan', [BarangController::class, 'riwayat']);


Route::get('/transaksi', [BarangController::class, 'transaksi']);


Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});

Route::get('/kasir/dashboard', function () {
    return view('kasir.dashboard');
});

Route::get('/kasir/dashboard', function () {
    return view('kasir.dashboard');
});

Route::get('/penjualan', [BarangController::class, 'riwayat'])->name('barang.riwayat');

Route::get('/kasir/dashboard', [BarangController::class, 'dashboard']);


Route::get('/logout', [AuthController::class, 'logout']);

Route::post('/logout', [AuthController::class, 'logout']); 