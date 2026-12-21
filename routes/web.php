<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\PembayaranController as AdminPembayaranController;
use App\Http\Controllers\Admin\PengajuanController as AdminPengajuanController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\TipeKamarController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\PembayaranController as UserPembayaranController;
use App\Http\Controllers\User\PengajuanController as UserPengajuanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Katalog publik
Route::get('/kamar', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/kamar/{kamar}', [KatalogController::class, 'show'])->name('katalog.show');

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profil untuk semua pengguna yang login (user dan admin)
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');

    // User dashboard, pengajuan sewa, dan pembayaran
    Route::middleware('role:user')->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

        Route::get('/pengajuan-saya', [UserPengajuanController::class, 'index'])->name('user.pengajuan.index');
        Route::get('/pengajuan-saya/{id}', [UserPengajuanController::class, 'show'])->name('user.pengajuan.show');
        Route::post('/pengajuan-saya/{id}/batal', [UserPengajuanController::class, 'cancel'])->name('user.pengajuan.cancel');
        Route::get('/kamar/{kamar}/ajukan', [UserPengajuanController::class, 'create'])->name('user.pengajuan.create');
        Route::post('/kamar/{kamar}/ajukan', [UserPengajuanController::class, 'store'])->name('user.pengajuan.store');

        Route::get('/pembayaran-saya', [UserPembayaranController::class, 'index'])->name('user.pembayaran.index');
        Route::get('/pembayaran-saya/{pembayaran}', [UserPembayaranController::class, 'show'])->name('user.pembayaran.show');
        Route::post('/pembayaran-saya/{pembayaran}/bukti', [UserPembayaranController::class, 'uploadBukti'])->name('user.pembayaran.bukti');
    });
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('pengajuan', [AdminPengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('pengajuan/{pengajuan}', [AdminPengajuanController::class, 'show'])->name('pengajuan.show');
    Route::post('pengajuan/{pengajuan}/setujui', [AdminPengajuanController::class, 'approve'])->name('pengajuan.approve');
    Route::post('pengajuan/{pengajuan}/tolak', [AdminPengajuanController::class, 'reject'])->name('pengajuan.reject');

    Route::resource('tipe-kamar', TipeKamarController::class);
    Route::resource('kamar', KamarController::class);
    Route::resource('pengguna', PenggunaController::class);

    Route::post('pembayaran/{pembayaran}/lunas', [AdminPembayaranController::class, 'markLunas'])->name('pembayaran.lunas');
    Route::post('pembayaran/{pembayaran}/tolak', [AdminPembayaranController::class, 'reject'])->name('pembayaran.tolak');
    Route::resource('pembayaran', AdminPembayaranController::class)->parameters(['pembayaran' => 'pembayaran']);
});
