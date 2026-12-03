<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardPublikController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\JenisSampahController;
use App\Http\Controllers\PenimbanganController;
use App\Http\Controllers\NasabahController;
use App\Http\Controllers\PengumpulanController;
use App\Http\Controllers\LaporanKegiatanController;
use App\Http\Controllers\RekapBulananController;
use App\Http\Controllers\PenyaluranController;

// Dashboard publik
Route::get('/', [DashboardPublikController::class, 'index'])
    ->name('dashboard.publik');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.proses');

// Halaman khusus pengelola
Route::middleware('auth')->group(function () {

    // Dashboard admin
    Route::get('/admin/dashboard', [DashboardAdminController::class, 'index'])
        ->name('admin.dashboard');

    // Jenis sampah
    Route::get('/admin/jenis-sampah', [JenisSampahController::class, 'index'])
        ->name('admin.jenis-sampah.index');

    Route::post('/admin/jenis-sampah', [JenisSampahController::class, 'store'])
        ->name('admin.jenis-sampah.store');

    Route::put('/admin/jenis-sampah/{jenisSampah}', [JenisSampahController::class, 'update'])
        ->name('admin.jenis-sampah.update');

    Route::patch('/admin/jenis-sampah/{jenisSampah}/status', [JenisSampahController::class, 'toggleStatus'])
        ->name('admin.jenis-sampah.status');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Penimbangan
    Route::view('/admin/penimbangan/tes', 'admin.penimbangan-tes')
        ->name('admin.penimbangan.tes');

    Route::get('/admin/penimbangan', [PenimbanganController::class, 'index'])
        ->name('admin.penimbangan.index');

    Route::post('/admin/penimbangan', [PenimbanganController::class, 'store'])
        ->name('admin.penimbangan.store');

    Route::put('/admin/penimbangan/{penimbangan}', [PenimbanganController::class, 'update'])
        ->name('admin.penimbangan.update');

    Route::delete('/admin/penimbangan/{penimbangan}', [PenimbanganController::class, 'destroy'])
        ->name('admin.penimbangan.destroy');

    // Data nasabah
    Route::get('/admin/nasabah', [NasabahController::class, 'index'])
        ->name('admin.nasabah.index');

    Route::post('/admin/nasabah', [NasabahController::class, 'store'])
        ->name('admin.nasabah.store');

    Route::put('/admin/nasabah/{nasabah}', [NasabahController::class, 'update'])
        ->name('admin.nasabah.update');

    Route::delete('/admin/nasabah/{nasabah}', [NasabahController::class, 'destroy'])
        ->name('admin.nasabah.destroy');

        // Pengumpulan
    Route::get('/admin/pengumpulan', [PengumpulanController::class, 'index'])
        ->name('admin.pengumpulan.index');

    Route::post('/admin/pengumpulan', [PengumpulanController::class, 'store'])
        ->name('admin.pengumpulan.store');

    Route::put('/admin/pengumpulan/{pengumpulan}', [PengumpulanController::class, 'update'])
        ->name('admin.pengumpulan.update');

    Route::delete('/admin/pengumpulan/{pengumpulan}', [PengumpulanController::class, 'destroy'])
        ->name('admin.pengumpulan.destroy');

    Route::get('/admin/nasabah/{nasabah}/riwayat', [PengumpulanController::class, 'riwayatNasabah'])
        ->name('admin.nasabah.riwayat');

    // Laporan kegiatan
    Route::get('/admin/laporan-kegiatan', [LaporanKegiatanController::class, 'index'])
        ->name('admin.laporan-kegiatan.index');

    Route::get('/admin/laporan-kegiatan/create', [LaporanKegiatanController::class, 'create'])
        ->name('admin.laporan-kegiatan.create');

    Route::post('/admin/laporan-kegiatan', [LaporanKegiatanController::class, 'store'])
        ->name('admin.laporan-kegiatan.store');

    Route::get('/admin/laporan-kegiatan/{id}', [LaporanKegiatanController::class, 'show'])
        ->name('admin.laporan-kegiatan.show');

    Route::get('/admin/laporan-kegiatan/{id}/edit', [LaporanKegiatanController::class, 'edit'])
        ->name('admin.laporan-kegiatan.edit');

    Route::put('/admin/laporan-kegiatan/{id}', [LaporanKegiatanController::class, 'update'])
        ->name('admin.laporan-kegiatan.update');

    Route::delete('/admin/laporan-kegiatan/{id}', [LaporanKegiatanController::class, 'destroy'])
        ->name('admin.laporan-kegiatan.destroy');

    // Rekap bulanan
    Route::get('/admin/rekap-bulanan', [RekapBulananController::class, 'index'])
        ->name('admin.rekap-bulanan.index');

    // Penyaluran hasil
    Route::get('/admin/penyaluran', [PenyaluranController::class, 'index'])
        ->name('admin.penyaluran.index');

    Route::post('/admin/penyaluran', [PenyaluranController::class, 'store'])
        ->name('admin.penyaluran.store');

    Route::put('/admin/penyaluran/{penyaluran}', [PenyaluranController::class, 'update'])
        ->name('admin.penyaluran.update');

    Route::delete('/admin/penyaluran/{penyaluran}', [PenyaluranController::class, 'destroy'])
        ->name('admin.penyaluran.destroy');
});
