<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\OperasionalController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PerlengkapanController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

// ─── Guest ──────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

// ─── Authenticated ──────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // ── Dashboard ───────────────────────────────────────────────
    Route::get('/dashboard/customer', [DashboardController::class, 'customer'])->middleware('role:customer')->name('dashboard.customer');
    Route::get('/dashboard/admin',    [DashboardController::class, 'admin'])->middleware('role:admin')->name('dashboard.admin');
    Route::get('/dashboard/kru',      [DashboardController::class, 'kru'])->middleware('role:kru')->name('dashboard.kru');
    Route::get('/dashboard/manajer',  [DashboardController::class, 'manajer'])->middleware('role:manajer')->name('dashboard.manajer');

    // ── Sprint 2: Jadwal ────────────────────────────────────────
    Route::get('/jadwal', [ReservasiController::class, 'jadwal'])->name('reservasi.jadwal');
    Route::get('/jadwal/cek', [ReservasiController::class, 'cekKetersediaan'])->name('reservasi.cek');

    // ── Sprint 3: Reservasi Customer ────────────────────────────
    Route::middleware('role:customer')->group(function () {
        Route::get('/reservasi/buat',                [ReservasiController::class, 'create'])->name('reservasi.create');
        Route::post('/reservasi/buat',               [ReservasiController::class, 'store'])->name('reservasi.store');
        Route::get('/reservasi/{reservasi}/invoice', [ReservasiController::class, 'invoice'])->name('reservasi.invoice');
        Route::get('/reservasi/riwayat',             [ReservasiController::class, 'riwayat'])->name('reservasi.riwayat');
    });

    // ── Sprint 4: Pembayaran Customer ───────────────────────────
    Route::middleware('role:customer')->group(function () {
        Route::get('/pembayaran/{reservasi}/bayar',  [PembayaranController::class, 'form'])->name('pembayaran.form');
        Route::post('/pembayaran/{reservasi}/bayar', [PembayaranController::class, 'bayar'])->name('pembayaran.bayar');
        Route::get('/pembayaran/{reservasi}/status', [PembayaranController::class, 'status'])->name('pembayaran.status');
    });

    // ── Sprint 4: Verifikasi Admin ──────────────────────────────
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/pembayaran', [PembayaranController::class, 'listAdmin'])->name('pembayaran.admin');
        Route::post('/admin/pembayaran/{pembayaran}/verifikasi', [PembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');
    });

    // ── Sprint 5: Transaksi Admin ───────────────────────────────
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/transaksi',                   [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::post('/admin/transaksi/{reservasi}/status', [TransaksiController::class, 'updateStatus'])->name('transaksi.updateStatus');
        Route::get('/admin/transaksi/{reservasi}',       [TransaksiController::class, 'show'])->name('transaksi.show');
    });

    // ── Sprint 5: Operasional Kru ───────────────────────────────
    Route::middleware('role:kru')->group(function () {
        Route::get('/kru/jadwal',                           [OperasionalController::class, 'jadwalHarian'])->name('operasional.jadwal');
        Route::get('/kru/laporan/{reservasi}',              [OperasionalController::class, 'formLaporan'])->name('operasional.laporan.form');
        Route::post('/kru/laporan/{reservasi}',             [OperasionalController::class, 'simpanLaporan'])->name('operasional.laporan.simpan');
    });

    // Riwayat kondisi (admin & kru bisa lihat)
    Route::get('/studio/riwayat-kondisi', [OperasionalController::class, 'riwayatKondisi'])
        ->middleware('role:admin,kru,manajer')
        ->name('operasional.riwayat');

    // ── Sprint 6: Perlengkapan Admin ────────────────────────────
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/perlengkapan',                        [PerlengkapanController::class, 'index'])->name('perlengkapan.index');
        Route::get('/admin/perlengkapan/tambah',                 [PerlengkapanController::class, 'create'])->name('perlengkapan.create');
        Route::post('/admin/perlengkapan',                       [PerlengkapanController::class, 'store'])->name('perlengkapan.store');
        Route::get('/admin/perlengkapan/{perlengkapan}/edit',    [PerlengkapanController::class, 'edit'])->name('perlengkapan.edit');
        Route::put('/admin/perlengkapan/{perlengkapan}',         [PerlengkapanController::class, 'update'])->name('perlengkapan.update');
        Route::post('/admin/perlengkapan/{perlengkapan}/toggle', [PerlengkapanController::class, 'toggleStatus'])->name('perlengkapan.toggle');
        Route::delete('/admin/perlengkapan/{perlengkapan}',      [PerlengkapanController::class, 'destroy'])->name('perlengkapan.destroy');
    });

    // ── Sprint 7: Laporan (admin & manajer) ─────────────────────
    Route::middleware('role:admin,manajer')->group(function () {
        Route::get('/laporan',              [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export-pdf',   [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
        Route::get('/laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
    });

    // ── Notifikasi semua role ───────────────────────────────────
    Route::get('/notifikasi',       [PembayaranController::class, 'notifikasi'])->name('notifikasi.index');
    Route::get('/notifikasi/count', [PembayaranController::class, 'jumlahNotifikasiBelumDibaca'])->name('notifikasi.count');
});
