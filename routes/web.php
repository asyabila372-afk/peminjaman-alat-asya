<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Peminjam;
use App\Http\Controllers\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // Dispatcher dashboard based on user role
    Route::get('dashboard', function (Request $request) {
        $user = $request->user();

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'petugas' => redirect()->route('petugas.dashboard'),
            'peminjam' => redirect()->route('peminjam.dashboard'),
            default => abort(403, 'Role tidak valid.'),
        };
    })->name('dashboard');

    // Admin Area
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('user', Admin\UserController::class)->except(['create', 'edit', 'show']);
        Route::resource('kategori', Admin\KategoriController::class)->except(['create', 'edit', 'show']);
        Route::resource('alat', Admin\AlatController::class)->except(['create', 'edit', 'show']);
        Route::get('peminjaman', [Admin\PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::get('log-aktivitas', [Admin\LogAktivitasController::class, 'index'])->name('log-aktivitas.index');
    });

    // Petugas Area
    Route::prefix('petugas')->name('petugas.')->middleware('role:petugas')->group(function () {
        Route::get('/', [Petugas\DashboardController::class, 'index'])->name('dashboard');
        Route::get('peminjaman', [Petugas\PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::patch('peminjaman/{peminjaman}/approve', [Petugas\PeminjamanController::class, 'approve'])->name('peminjaman.approve');
        Route::patch('peminjaman/{peminjaman}/reject', [Petugas\PeminjamanController::class, 'reject'])->name('peminjaman.reject');
        Route::get('pengembalian', [Petugas\PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::post('pengembalian/{pengembalian}/konfirmasi', [Petugas\PengembalianController::class, 'konfirmasi'])->name('pengembalian.konfirmasi');
        Route::post('pengembalian/{pengembalian}/verifikasi-denda', [Petugas\PengembalianController::class, 'verifikasiDenda'])->name('pengembalian.verifikasi-denda');
        Route::get('laporan', [Petugas\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/cetak', [Petugas\LaporanController::class, 'cetak'])->name('laporan.cetak');
    });

    // Peminjam Area
    Route::prefix('peminjam')->name('peminjam.')->middleware('role:peminjam')->group(function () {
        Route::get('/', [Peminjam\DashboardController::class, 'index'])->name('dashboard');
        Route::get('alat', [Peminjam\AlatController::class, 'index'])->name('alat.index');
        Route::resource('peminjaman', Peminjam\PeminjamanController::class)->only(['index', 'create', 'store']);
        Route::post('peminjaman/{peminjaman}/ajukan-kembali', [Peminjam\PeminjamanController::class, 'ajukanKembali'])->name('peminjaman.ajukan-kembali');
        Route::post('pengembalian/{pengembalian}/upload-bukti', [Peminjam\PeminjamanController::class, 'uploadBukti'])->name('pengembalian.upload-bukti');
    });
});

require __DIR__.'/settings.php';
