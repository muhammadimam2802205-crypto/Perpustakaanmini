<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\MemberLoginController;
use App\Http\Controllers\Auth\MemberRegisterController;
use App\Http\Controllers\Auth\LogoutController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('member.login');
});

// ==================== AUTH ROUTES ====================

// Admin Login
Route::prefix('sign')->group(function () {
    Route::get('/admin', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin', [AdminLoginController::class, 'login']);
});

Route::prefix('sign')->group(function () {
    Route::get('/member', [MemberLoginController::class, 'showLoginForm'])->name('member.login');
    Route::post('/member', [MemberLoginController::class, 'login']);
});

Route::get('/sign/register', [MemberRegisterController::class, 'showRegisterForm'])->name('member.register');
Route::post('/sign/register', [MemberRegisterController::class, 'register']);

// Logout
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

// ==================== ADMIN ROUTES ====================

Route::prefix('admin')
    ->middleware(['admin'])
    ->name('admin.')
    ->group(function () {
        
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        
        // Buku Management
        Route::resource('buku', App\Http\Controllers\Admin\BukuController::class);
        
        // Member Management
        Route::get('/member', [App\Http\Controllers\Admin\MemberController::class, 'index'])->name('member.index');
        Route::delete('/member/{nisn}', [App\Http\Controllers\Admin\MemberController::class, 'destroy'])->name('member.destroy');
        
        // Peminjaman Management
        Route::get('/peminjaman', [App\Http\Controllers\Admin\PeminjamanController::class, 'index'])->name('peminjaman.index');
        
        // Pengembalian Management
        Route::get('/pengembalian', [App\Http\Controllers\Admin\PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::delete('/pengembalian/{id}', [App\Http\Controllers\Admin\PengembalianController::class, 'destroy'])->name('pengembalian.destroy');
        
        // Denda Management
        Route::get('/denda', [App\Http\Controllers\Admin\DendaController::class, 'index'])->name('denda.index');
    });

// ==================== MEMBER ROUTES ====================

Route::prefix('member')
    ->middleware(['member'])
    ->name('member.')
    ->group(function () {
        
        Route::get('/dashboard', [App\Http\Controllers\Member\DashboardController::class, 'index'])->name('dashboard');
        
        // Buku
        Route::get('/buku', [App\Http\Controllers\Member\BukuController::class, 'index'])->name('buku.index');
        Route::get('/buku/{id}', [App\Http\Controllers\Member\BukuController::class, 'show'])->name('buku.show');
        
        // Peminjaman
        Route::get('/peminjaman', [App\Http\Controllers\Member\PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/create/{id}', [App\Http\Controllers\Member\PeminjamanController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman', [App\Http\Controllers\Member\PeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::get('/peminjaman/return/{id}', [App\Http\Controllers\Member\PeminjamanController::class, 'returnForm'])->name('peminjaman.return');
        Route::post('/peminjaman/return', [App\Http\Controllers\Member\PeminjamanController::class, 'returnBook'])->name('peminjaman.return.store');
        
        // Pengembalian
        Route::get('/pengembalian', [App\Http\Controllers\Member\PengembalianController::class, 'index'])->name('pengembalian.index');
        
        // Denda
        Route::get('/denda', [App\Http\Controllers\Member\DendaController::class, 'index'])->name('denda.index');
        Route::get('/denda/bayar/{id}', [App\Http\Controllers\Member\DendaController::class, 'paymentForm'])->name('denda.payment');
        Route::post('/denda/bayar', [App\Http\Controllers\Member\DendaController::class, 'pay'])->name('denda.pay');
    });