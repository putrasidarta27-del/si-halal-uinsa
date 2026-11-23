<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuditorDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\DataAdministrasiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PenugasanController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\RiwayatRevisiController;
use App\Http\Controllers\SinkronisasiController;
use Illuminate\Support\Facades\Route;

// Guest routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Authenticated routes
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin LPH Dashboard & Fitur Admin
Route::middleware(['auth', 'role:Admin LPH'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/sinkronisasi', [SinkronisasiController::class, 'index'])->name('admin.sinkronisasi');
    Route::post('/admin/sinkronisasi/simulasi', [SinkronisasiController::class, 'syncSimulation'])->name('admin.sinkronisasi.simulasi');
    
    // Fitur Data Pengajuan
    Route::get('/admin/pengajuan', [PengajuanController::class, 'index'])->name('admin.pengajuan');
    Route::get('/admin/pengajuan/tambah', [PengajuanController::class, 'create'])->name('admin.pengajuan.create');
    Route::post('/admin/pengajuan', [PengajuanController::class, 'store'])->name('admin.pengajuan.store');
    Route::get('/admin/pengajuan/{id}/berhasil', [PengajuanController::class, 'success'])->name('admin.pengajuan.success');
    Route::get('/admin/pengajuan/{id}/edit', [PengajuanController::class, 'edit'])->name('admin.pengajuan.edit');
    Route::put('/admin/pengajuan/{id}', [PengajuanController::class, 'update'])->name('admin.pengajuan.update');
    Route::get('/admin/pengajuan/{id}', [PengajuanController::class, 'show'])->name('admin.pengajuan.show');

    // Fitur Dokumen Pengajuan
    Route::get('/admin/dokumen', [DokumenController::class, 'index'])->name('admin.dokumen');
    Route::get('/admin/dokumen/{idPengajuan}', [DokumenController::class, 'show'])->name('admin.dokumen.show');
    Route::get('/admin/dokumen/{idPengajuan}/unggah/{idDokumen}', [DokumenController::class, 'uploadForm'])->name('admin.dokumen.upload.form');
    Route::post('/admin/dokumen/{idDokumen}/unggah', [DokumenController::class, 'upload'])->name('admin.dokumen.upload');
    Route::get('/admin/dokumen/{idPengajuan}/perbarui/{idDokumen}', [DokumenController::class, 'updateForm'])->name('admin.dokumen.update.form');
    Route::post('/admin/dokumen/{idDokumen}/perbarui', [DokumenController::class, 'update'])->name('admin.dokumen.update');
    Route::get('/admin/dokumen/{idDokumen}/berhasil', [DokumenController::class, 'success'])->name('admin.dokumen.success');
    Route::get('/admin/dokumen/{idDokumen}/pratinjau', [DokumenController::class, 'preview'])->name('admin.dokumen.preview');
    Route::get('/admin/dokumen/{idDokumen}/file', [DokumenController::class, 'serveFile'])->name('admin.dokumen.file');
    Route::get('/admin/dokumen/{idDokumen}/unduh', [DokumenController::class, 'downloadFile'])->name('admin.dokumen.download');

    // Fitur Verifikasi Pembayaran
    Route::get('/admin/pembayaran', [PembayaranController::class, 'index'])->name('admin.pembayaran');
    Route::get('/admin/pembayaran/{id}', [PembayaranController::class, 'show'])->name('admin.pembayaran.show');
    Route::post('/admin/pembayaran/{id}/verifikasi', [PembayaranController::class, 'verify'])->name('admin.pembayaran.verify');
    Route::get('/admin/pembayaran/{id}/bukti', [PembayaranController::class, 'previewBukti'])->name('admin.pembayaran.bukti');

    // Fitur Penugasan Auditor
    Route::get('/admin/penugasan', [PenugasanController::class, 'index'])->name('admin.penugasan');
    Route::get('/admin/penugasan/{id}', [PenugasanController::class, 'show'])->name('admin.penugasan.show');
    Route::get('/admin/penugasan/{id}/pilih', [PenugasanController::class, 'chooseAuditor'])->name('admin.penugasan.choose');
    Route::post('/admin/penugasan/{id}', [PenugasanController::class, 'store'])->name('admin.penugasan.store');
    Route::get('/admin/penugasan/{id}/detail', [PenugasanController::class, 'detailPenugasan'])->name('admin.penugasan.detail');
    Route::post('/admin/penugasan/{id}/kirim-ulang-notifikasi', [PenugasanController::class, 'resendNotification'])->name('admin.penugasan.notifikasi.ulang');

    // Fitur Monitoring Pemeriksaan
    Route::get('/admin/monitoring', [MonitoringController::class, 'index'])->name('admin.monitoring');
    Route::get('/admin/monitoring/{id}', [MonitoringController::class, 'show'])->name('admin.monitoring.show');

    // Fitur Riwayat Revisi
    Route::get('/admin/riwayat', [RiwayatRevisiController::class, 'index'])->name('admin.riwayat');
    Route::get('/admin/riwayat/{id}', [RiwayatRevisiController::class, 'show'])->name('admin.riwayat.show');

    // Fitur Notifikasi
    Route::get('/admin/notifikasi', [NotifikasiController::class, 'index'])->name('admin.notifikasi');
    Route::get('/admin/notifikasi/{id}', [NotifikasiController::class, 'show'])->name('admin.notifikasi.show');
    Route::post('/admin/notifikasi/{id}/baca', [NotifikasiController::class, 'tandaiDibaca'])->name('admin.notifikasi.baca');
    Route::post('/admin/notifikasi/baca-semua', [NotifikasiController::class, 'tandaiSemuaDibaca'])->name('admin.notifikasi.baca-semua');

    // Fitur Laporan Pemeriksaan
    Route::get('/admin/laporan', [LaporanController::class, 'index'])->name('admin.laporan');
    Route::get('/admin/laporan/{id}', [LaporanController::class, 'show'])->name('admin.laporan.show');

    // Fitur Data Administrasi
    Route::get('/admin/data-administrasi', [DataAdministrasiController::class, 'index'])->name('admin.administrasi');
    Route::get('/admin/data-administrasi/tambah', [DataAdministrasiController::class, 'create'])->name('admin.administrasi.create');
    Route::post('/admin/data-administrasi', [DataAdministrasiController::class, 'store'])->name('admin.administrasi.store');
    Route::get('/admin/data-administrasi/{id}/edit', [DataAdministrasiController::class, 'edit'])->name('admin.administrasi.edit');
    Route::put('/admin/data-administrasi/{id}', [DataAdministrasiController::class, 'update'])->name('admin.administrasi.update');
    Route::get('/admin/data-administrasi/{id}', [DataAdministrasiController::class, 'show'])->name('admin.administrasi.show');
});

// Auditor Dashboard
Route::middleware(['auth', 'role:Auditor'])->group(function () {
    Route::get('/auditor/dashboard', [AuditorDashboardController::class, 'index'])->name('auditor.dashboard');
});
