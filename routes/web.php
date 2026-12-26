<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

// Halaman Multi-Page Application (Publik)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/layanan', [HomeController::class, 'layanan'])->name('layanan');
Route::get('/mulai-pesan', [HomeController::class, 'mulaiPesan'])->name('mulai-pesan');
Route::redirect('/simulasi-order', '/mulai-pesan')->name('simulasi-order');
Route::get('/keunggulan', [HomeController::class, 'keunggulan'])->name('keunggulan');
Route::get('/info-lokasi', [HomeController::class, 'infoLokasi'])->name('info-lokasi');

// Pelacakan Resi Publik (Tamu / Guest & Member)
Route::get('/cek-resi', [TrackingController::class, 'index'])->name('cek-resi');
Route::post('/cek-resi', [TrackingController::class, 'search'])->name('cek-resi.search');

// Checkout Pemesanan (Guest & Member)
Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');

// Rute Autentikasi Tamu (Guest Only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Rute Pengguna Terautentikasi (Auth Only)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dasbor Member / Pelanggan
    Route::get('/member/dashboard', [MemberController::class, 'dashboard'])->name('member.dashboard');
    Route::get('/member/order/{id}', [MemberController::class, 'orderDetail'])->name('member.order.detail');
    Route::post('/member/order/{id}/upload-bukti', [MemberController::class, 'uploadBuktiBayar'])->name('member.order.upload-bukti');
    Route::post('/member/order/{id}/acc-desain', [MemberController::class, 'accDesain'])->name('member.order.acc-desain');

    // Pengaturan Profil Member & Foto Profil
    Route::get('/member/profile', [MemberController::class, 'profile'])->name('member.profile');
    Route::post('/member/profile', [MemberController::class, 'updateProfile'])->name('member.profile.update');
    Route::match(['POST', 'DELETE'], '/member/profile/avatar/delete', [MemberController::class, 'deleteAvatar'])->name('member.profile.avatar.delete');
});

// Dasbor Admin (Hanya untuk Admin & Pemilik)
Route::middleware(['auth', 'role:admin,pemilik'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('produk', \App\Http\Controllers\Admin\ProductController::class);
    Route::delete('produk/image/{id}', [\App\Http\Controllers\Admin\ProductController::class, 'destroyImage'])->name('admin.produk.image.destroy');

    // Manajemen Pesanan Admin
    Route::get('/admin/orders/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('admin.orders.show');
    Route::post('/admin/orders/{id}/verifikasi-pembayaran', [\App\Http\Controllers\Admin\OrderController::class, 'verifikasiPembayaran'])->name('admin.orders.verifikasi-pembayaran');
    Route::post('/admin/orders/{id}/acc-wa', [\App\Http\Controllers\Admin\OrderController::class, 'accWa'])->name('admin.orders.acc-wa');
    Route::post('/admin/orders/{id}/upload-draf', [\App\Http\Controllers\Admin\OrderController::class, 'uploadDrafDesain'])->name('admin.orders.upload-draf');
    Route::post('/admin/orders/{id}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('admin.orders.update-status');

    // Pengaturan Informasi Toko (CMS Settings)
    Route::get('/admin/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('admin.settings.index');
    Route::post('/admin/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('admin.settings.update');
});
