<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PenggunaController;

// Login
Route::get('/', function () {
    return view('loginRegister');
})->name('loginRegister');

// Route::post('/register', [PenggunaController::class, 'registerAPI']);
// Route::post('/login', [PenggunaController::class, 'loginAPI']);

// Pengecekan login
Route::post('/', function (Request $request) {
    // Validasi
    $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);

    // Hardcoded credentials
    $adminUsername = 'admin';
    $adminPassword = '123';

    // pPengecekan credentials
    if ($request->input('username') === $adminUsername && $request->input('password') === $adminPassword) {
        // Redirect to admin dashboard
        return redirect()->route('admin.data_barang');
    }

    // Jika benar, ke home
    return redirect()->route('home')->with('error', 'Invalid credentials');
})->name('login');

// Routing admin
Route::get('/admin/dataBarang', [AdminController::class, 'dataBarang'])->name('admin.dataBarang');
Route::get('/admin/dataLelang', [AdminController::class, 'dataBarang'])->name('admin.dataLelang');
Route::get('/admin/dataPelanggan', [AdminController::class, 'dataBarang'])->name('admin.dataPelanggan');

Route::get('/home', function () {
    $item = [
        [
            'foto' => 'image/laptop.jpg',
            'nama_barang' => 'Laptop3',
            'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
                            Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                            Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. 
                            Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
            'harga_awal' => 12000000,
            'kondisi' => 'Baik',
            'start_bid' => '2024-10-20 15:20:00',
            'end_bid' => '2024-10-27 14:20:15'
        ],
        [
            'foto' => 'image/tv.jpg',
            'nama_barang' => 'Tv3',
            'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
                            Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                            Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. 
                            Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
            'harga_awal' => 25000000,
            'kondisi' => 'Baik',
            'start_bid' => '2024-10-24 16:30:10',
            'end_bid' => '2024-10-25 10:25:00'
        ],
    ];

    session(['items' => $item]);

    return view('home', [
        'item' => $item
    ]);
})->name('home');

Route::get('/browseProduct', function () {
    $items = session('items', []);
    return view('browseProduct', ['item' => $items]);
})->name('browseProduct');

Route::get('/detail_barang/{id}', function ($id) {
    $items = session('items', []);
    $selectedItem = collect($items)->firstWhere('nama_barang', $id);

    return view('detail_barang', ['item' => $selectedItem]);
})->name('detail_barang');

Route::get('/showProfile', function () {
    return view('showProfile');
})->name('showProfile');

// Route for edit profile
Route::get('/edit-profile', function () {
    return view('editProfile');
})->name('editProfile');

// Route for change password
Route::get('/change-password', function () {
    return view('changePassword');
})->name('changePassword');

// Route for settings
Route::get('/settings', function () {
    return view('settings');
})->name('settings');

Route::delete('/delete-account', function () {
    // Logika untuk menghapus akun
    // Misalnya, Anda bisa menggunakan model User untuk menghapus akun
    // Auth::user()->delete();
    
    return redirect()->route('settings')->with('success', 'Akun berhasil dihapus.');
})->name('account.delete');

Route::get('/jual_barang', function () {
    return view('jual_barang');
});

Route::post('/jual_barang', function (Request $request) {
    $item = [
        'name' => $request->input('item_name'),
        'price' => $request->input('item_price'),
        'image' => $request->file('item_image')->store('public/images'),
        'description' => $request->input('description'),
        'condition' => $request->input('condition'),
    ];
    $address = "Jl. Pegangsaat Timur No.04, RT.01/RW.01, Kab. bebas, DI Yogyakarta, ID 33212";

    return view('jual_barang', compact('item', 'address'));
})->name('jual_barang');

Route::get('/payment', [PaymentController::class, 'index'])->name('payment');

Route::post('/berhasilPayment', [PaymentController::class, 'paymentSuccess'])->name('payment.success');

Route::get('/berhasilPayment', [PaymentController::class, 'showPaymentSuccess'])->name('payment.showSuccess');


// Controler
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, "index"])->name('admin.dashboard');
    Route::get('/data_barang', [AdminController::class, "dataBarang"])->name('admin.data_barang');
    Route::get('/data_lelang', [AdminController::class, "dataLelang"])->name('admin.data_lelang');
});