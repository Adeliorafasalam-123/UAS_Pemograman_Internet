<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\Seminar;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// LOGIN & REGISTER
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth'); //->middleware('auth') artinya route ini hanya bisa diakses oleh user yang sudah login, jika user belum login maka akan diarahkan ke halaman login.

// POV USER / CLIENT (WAJIB LOGIN - BISA DIAKSES USER MAUPUN ADMIN)
Route::middleware('auth')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('user.home');
    Route::get('/seminar/{id}', [UserController::class, 'detail'])->name('user.seminar.detail');
    Route::get('/keranjang', [UserController::class, 'keranjang'])->name('user.cart.index');
    Route::post('/keranjang/tambah/{id}', [UserController::class, 'tambahKeranjang'])->name('user.cart.add');
    Route::patch('/keranjang/update/{id}', [UserController::class, 'updateKeranjang'])->name('user.cart.update');
    Route::delete('/keranjang/hapus/{id}', [UserController::class, 'hapusKeranjang'])->name('user.cart.remove');
    Route::post('/checkout', [UserController::class, 'checkout'])->name('user.checkout');
});

// POV ADMIN (WAJIB LOGIN SEBAGAI ADMIN)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    // CRUD Seminar & Workshop
    Route::get('/event', [Seminar::class, 'index'])->name('seminar.index');
    Route::get('/event/create', [Seminar::class, 'createSeminar'])->name('seminar.create');
    Route::post('/event', [Seminar::class, 'store'])->name('seminar.store');
    Route::get('/event/{id}', [Seminar::class, 'show'])->name('seminar.show');
    Route::get('/event/{id}/edit', [Seminar::class, 'edit'])->name('seminar.edit');
    Route::put('/event/{id}', [Seminar::class, 'update'])->name('seminar.update');
    Route::delete('/event/{id}', [Seminar::class, 'destroy'])->name('seminar.destroy');
    // CRUD Kategori
    Route::resource('kategori', KategoriController::class);

    // Transaksi Penjualan
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
});
