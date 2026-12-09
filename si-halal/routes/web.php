<?php

use App\Http\Controllers\AdminAkunAuditorController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuditorCatatanController;
use App\Http\Controllers\AuditorDashboardController;
use App\Http\Controllers\AuditorDokumenRevisiController;
use App\Http\Controllers\AuditorLaporanController;
use App\Http\Controllers\AuditorNotifikasiController;
use App\Http\Controllers\AuditorPemeriksaanUlangController;
use App\Http\Controllers\AuditorPemeriksaanController;
use App\Http\Controllers\AuditorPenugasanController;
use App\Http\Controllers\AuditorRiwayatRevisiController;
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
use App\Http\Controllers\TarifPembayaranController;
use Illuminate\Support\Facades\Route;

// Guest routes
Route::get('/', function () {
    return redirect()->route('login.admin');
});

Route::get('/login', function () {
    return redirect()->route('login.admin');
})->name('login');
Route::get('/login/admin', [AuthController::class, 'showAdminLoginForm'])->name('login.admin');
Route::post('/login/admin', [AuthController::class, 'loginAdmin'])->name('login.post');
Route::get('/login/auditor', [AuthController::class, 'showAuditorLoginForm'])->name('login.auditor');
Route::post('/login/auditor', [AuthController::class, 'loginAuditor'])->name('login.auditor.post');

Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');

Route::get('/sesi-berakhir', [AuthController::class, 'sesiBerakhir'])->name('sesi.berakhir');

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
    Route::get('/admin/pengajuan/lookup-business', [PengajuanController::class, 'lookupBusinessProfile'])->name('admin.pengajuan.lookup-business');
    Route::get('/admin/pengajuan/{id}/berhasil', [PengajuanController::class, 'success'])->name('admin.pengajuan.success');
    Route::get('/admin/pengajuan/{id}/edit', [PengajuanController::class, 'edit'])->name('admin.pengajuan.edit');
    Route::put('/admin/pengajuan/{id}', [PengajuanController::class, 'update'])->name('admin.pengajuan.update');
    Route::delete('/admin/pengajuan/{id}', [PengajuanController::class, 'destroy'])->name('admin.pengajuan.destroy');
    Route::get('/admin/pengajuan/{id}', [PengajuanController::class, 'show'])->name('admin.pengajuan.show');

    // Fitur Dokumen Pengajuan
    Route::get('/admin/dokumen', [DokumenController::class, 'index'])->name('admin.dokumen');
    Route::get('/admin/dokumen/{idPengajuan}', [DokumenController::class, 'show'])->name('admin.dokumen.show');
    Route::post('/admin/dokumen/{idPengajuan}/tambahkan', [DokumenController::class, 'addRequirement'])->name('admin.dokumen.add');
    Route::put('/admin/dokumen/{idPengajuan}/nama/{idDokumen}', [DokumenController::class, 'renameRequirement'])->name('admin.dokumen.rename');
    Route::delete('/admin/dokumen/{idPengajuan}/hapus/{idDokumen}', [DokumenController::class, 'deleteRequirement'])->name('admin.dokumen.delete');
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
    Route::get('/admin/tarif-pembayaran', [TarifPembayaranController::class, 'index'])->name('admin.tarif-pembayaran');
    Route::put('/admin/tarif-pembayaran', [TarifPembayaranController::class, 'update'])->name('admin.tarif-pembayaran.update');
    Route::get('/admin/pembayaran/{id}', [PembayaranController::class, 'show'])->name('admin.pembayaran.show');
    Route::put('/admin/pembayaran/{id}', [PembayaranController::class, 'updateDetails'])->name('admin.pembayaran.update');
    Route::post('/admin/pembayaran/{id}/verifikasi', [PembayaranController::class, 'verify'])->name('admin.pembayaran.verify');
    Route::get('/admin/pembayaran/{id}/bukti', [PembayaranController::class, 'previewBukti'])->name('admin.pembayaran.bukti');

    // Fitur Penugasan Auditor
    Route::get('/admin/penugasan', [PenugasanController::class, 'index'])->name('admin.penugasan');
    Route::put('/admin/penugasan/auditor/{auditorId}/ketersediaan', [PenugasanController::class, 'updateAuditorAvailability'])->name('admin.penugasan.auditor.availability');
    Route::get('/admin/penugasan/{id}', [PenugasanController::class, 'show'])->name('admin.penugasan.show');
    Route::get('/admin/penugasan/{id}/pilih', [PenugasanController::class, 'chooseAuditor'])->name('admin.penugasan.choose');
    Route::post('/admin/penugasan/{id}', [PenugasanController::class, 'store'])->name('admin.penugasan.store');
    Route::put('/admin/penugasan/{id}/auditor/{assignmentId}', [PenugasanController::class, 'updateAuditor'])->name('admin.penugasan.auditor.update');
    Route::delete('/admin/penugasan/{id}/auditor/{assignmentId}', [PenugasanController::class, 'deleteAuditor'])->name('admin.penugasan.auditor.delete');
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
    Route::get('/admin/laporan/{id}/unduh', [LaporanController::class, 'downloadPdf'])->name('admin.laporan.unduh');

    // Fitur Data Administrasi
    Route::get('/admin/data-administrasi', [DataAdministrasiController::class, 'index'])->name('admin.administrasi');
    Route::get('/admin/data-administrasi/tambah', [DataAdministrasiController::class, 'create'])->name('admin.administrasi.create');
    Route::post('/admin/data-administrasi', [DataAdministrasiController::class, 'store'])->name('admin.administrasi.store');
    Route::get('/admin/data-administrasi/{id}/edit', [DataAdministrasiController::class, 'edit'])->name('admin.administrasi.edit');
    Route::put('/admin/data-administrasi/{id}', [DataAdministrasiController::class, 'update'])->name('admin.administrasi.update');
    Route::get('/admin/data-administrasi/{id}', [DataAdministrasiController::class, 'show'])->name('admin.administrasi.show');

    // Fitur Verifikasi Akun Auditor
    Route::get('/admin/akun-auditor', [AdminAkunAuditorController::class, 'index'])->name('admin.akun');
    Route::get('/admin/akun-auditor/{id}', [AdminAkunAuditorController::class, 'show'])->name('admin.akun.show');
    Route::post('/admin/akun-auditor/{id}/setujui', [AdminAkunAuditorController::class, 'setujui'])->name('admin.akun.setujui');
    Route::post('/admin/akun-auditor/{id}/tolak', [AdminAkunAuditorController::class, 'tolak'])->name('admin.akun.tolak');
});

// Auditor Dashboard
Route::middleware(['auth', 'role:Auditor'])->group(function () {
    Route::get('/auditor/dashboard', [AuditorDashboardController::class, 'index'])->name('auditor.dashboard');

    // Fitur Penugasan Saya
    Route::get('/auditor/penugasan', [AuditorPenugasanController::class, 'index'])->name('auditor.penugasan');
    Route::get('/auditor/penugasan/{id}', [AuditorPenugasanController::class, 'show'])->name('auditor.penugasan.show');
    Route::get('/auditor/dokumen/{idDokumen}/file', [AuditorPenugasanController::class, 'serveDocument'])->name('auditor.dokumen.file');

    // Fitur Pemeriksaan Audit
    Route::post('/auditor/pemeriksaan/mulai/{id}', [AuditorPemeriksaanController::class, 'start'])->name('auditor.pemeriksaan.mulai');
    Route::get('/auditor/pemeriksaan/{id}', [AuditorPemeriksaanController::class, 'show'])->name('auditor.pemeriksaan.show');
    Route::post('/auditor/pemeriksaan/{id}/simpan', [AuditorPemeriksaanController::class, 'saveDraft'])->name('auditor.pemeriksaan.simpan');
    Route::post('/auditor/pemeriksaan/{id}/selesai', [AuditorPemeriksaanController::class, 'complete'])->name('auditor.pemeriksaan.selesai');

    // Fitur Catatan Perbaikan
    Route::get('/auditor/catatan', [AuditorCatatanController::class, 'index'])->name('auditor.catatan.index');
    Route::get('/auditor/catatan/{id}', [AuditorCatatanController::class, 'show'])->name('auditor.catatan.show');
    Route::post('/auditor/catatan/{id}', [AuditorCatatanController::class, 'store'])->name('auditor.catatan.store');
    Route::put('/auditor/catatan/{id}/temuan/{idCatatan}', [AuditorCatatanController::class, 'update'])->name('auditor.catatan.update');
    Route::delete('/auditor/catatan/{id}/temuan/{idCatatan}', [AuditorCatatanController::class, 'destroy'])->name('auditor.catatan.destroy');

    // Fitur Dokumen Revisi
    Route::get('/auditor/dokumen-revisi', [AuditorDokumenRevisiController::class, 'index'])->name('auditor.revisi');
    Route::get('/auditor/dokumen-revisi/{id}/file', [AuditorDokumenRevisiController::class, 'serveDocument'])->name('auditor.revisi.file');
    Route::get('/auditor/dokumen-revisi/{id}', [AuditorDokumenRevisiController::class, 'show'])->name('auditor.revisi.show');
    Route::post('/auditor/dokumen-revisi/{id}', [AuditorDokumenRevisiController::class, 'store'])->name('auditor.revisi.store');

    // Fitur Pemeriksaan Ulang
    Route::get('/auditor/pemeriksaan-ulang', [AuditorPemeriksaanUlangController::class, 'index'])->name('auditor.ulang');
    Route::get('/auditor/pemeriksaan-ulang/{id}', [AuditorPemeriksaanUlangController::class, 'show'])->name('auditor.ulang.show');
    Route::post('/auditor/pemeriksaan-ulang/{id}/simpan', [AuditorPemeriksaanUlangController::class, 'saveDraft'])->name('auditor.ulang.simpan');
    Route::post('/auditor/pemeriksaan-ulang/{id}/selesai', [AuditorPemeriksaanUlangController::class, 'complete'])->name('auditor.ulang.selesai');

    // Fitur Riwayat Revisi
    Route::get('/auditor/riwayat', [AuditorRiwayatRevisiController::class, 'index'])->name('auditor.riwayat');
    Route::get('/auditor/riwayat/{id}', [AuditorRiwayatRevisiController::class, 'show'])->name('auditor.riwayat.show');

    // Fitur Laporan Pemeriksaan
    Route::get('/auditor/laporan', [AuditorLaporanController::class, 'index'])->name('auditor.laporan');
    Route::get('/auditor/laporan/susun/{id}', [AuditorLaporanController::class, 'create'])->name('auditor.laporan.create');
    Route::post('/auditor/laporan/simpan/{id}', [AuditorLaporanController::class, 'store'])->name('auditor.laporan.store');
    Route::get('/auditor/laporan/{id}', [AuditorLaporanController::class, 'show'])->name('auditor.laporan.show');
    Route::get('/auditor/laporan/{id}/unduh', [AuditorLaporanController::class, 'downloadPdf'])->name('auditor.laporan.unduh');

    // Fitur Notifikasi
    Route::get('/auditor/notifikasi', [AuditorNotifikasiController::class, 'index'])->name('auditor.notifikasi');
    Route::get('/auditor/notifikasi/{id}', [AuditorNotifikasiController::class, 'show'])->name('auditor.notifikasi.show');
    Route::post('/auditor/notifikasi/{id}/baca', [AuditorNotifikasiController::class, 'tandaiDibaca'])->name('auditor.notifikasi.baca');
    Route::post('/auditor/notifikasi/baca-semua', [AuditorNotifikasiController::class, 'tandaiSemuaDibaca'])->name('auditor.notifikasi.baca-semua');
});
