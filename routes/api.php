<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\LelangController;

Route::post('/register', [PenggunaController::class, 'registerAPI'])->name('api.register');
Route::post('/login', [PenggunaController::class, 'loginAPI'])->name('api.login');

Route::middleware('auth:sanctum')->group(function () {
    // user
    Route::get('/user/profile', [PenggunaController::class, 'showUserProfile'])->name('api.user.profile');
    Route::put('/user/profile', [PenggunaController::class, 'updateUserProfile'])->name('api.user.update');
    Route::put('/user/password', [PenggunaController::class, 'updateUserPassword'])->name('api.user.password');
    Route::delete('/user/delete-account', [PenggunaController::class, 'deleteUserAccount'])->name('account.delete');
    
    Route::get('/loginAPI', function () {
        return view('admin.loginRegister');
    })->name('login.page');e('login.page');    
    
    Route::get('/user', function (Request $request) {
        return response()->json([
            'user' => [
                'username' => $request->user()->username,
                ]
            ], 200);
        })->name('api.user');
        
        
        Route::put('/admin/barang/{id}', [BarangController::class, 'update'])->name('api.admin.update');
        Route::delete('/admin/barang/{id}', [BarangController::class, 'destroy'])->name('api.admin.delete');
        
        // API untuk Barang
        Route::get('/barang', [BarangController::class, 'index']);
        Route::post('/barang', [BarangController::class, 'jualAPI'])->name('api.jual');
        Route::get('/barang', [BarangController::class, 'index'])->name('api.barang.user');
        Route::get('/barang/{id}', [BarangController::class, 'show'])->name('auctionDetailRoute');
        
        // Lelang
        Route::get('/lelang', [LelangController::class, 'index']);
        Route::get('/lelang/{id}', [LelangController::class, 'show'])->name('detail_barang');
        Route::post('/lelang', [LelangController::class, 'store']);
        Route::put('/lelang/{id}', [LelangController::class, 'update']);
        Route::delete('/lelang/{id}', [LelangController::class, 'destroy']);

        // logout
        Route::post('/logout', [PenggunaController::class, 'logoutAPI'])->name('api.logout');
});
