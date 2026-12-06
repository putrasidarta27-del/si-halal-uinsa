@extends('layouts.dashboard')

@section('title', 'Catatan Perbaikan • SI-HALAL')

@section('extra-css')
<style>
    /* Global Page Styling */
    .page-header-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        gap: 16px;
        flex-wrap: wrap;
    }
    .page-title {
        font-size: 24px;
        font-weight: 700;
        color: #203B2E;
        margin: 0;
        letter-spacing: -0.02em;
    }
    .pill-status-header {
        display: inline-flex;
        align-items: center;
        padding: 5px 14px;
        background-color: #FEF3C7;
        color: #B45309;
        font-size: 11px;
        font-weight: 600;
        border-radius: 12px;
    }

    /* Breadcrumbs */
    .breadcrumb-row {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        color: #6A7C70;
        margin-bottom: 12px;
    }
    .breadcrumb-row a {
        color: #203B2E;
        text-decoration: none;
        font-weight: 500;
    }
    .breadcrumb-row a:hover {
        color: #103F35;
        text-decoration: underline;
    }
    .breadcrumb-separator {
        color: #A3B5AA;
        font-size: 11px;
    }

    /* Banners */
    .alert-banner {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 18px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 13px;
        line-height: 1.4;
    }
    .alert-banner.red {
        background-color: #FEF2F2;
        border: 1px solid #FCA5A5;
        color: #DC2626;
    }
    .alert-banner.green {
        background-color: #EDF5EE;
        border: 1px solid #C6E2D1;
        color: #166534;
    }
    .alert-banner.amber {
        background-color: #FFFBEB;
        border: 1px solid #FDE68A;
        color: #92400E;
    }
    .alert-banner-title {
        font-weight: 700;
        margin-bottom: 2px;
    }
    .alert-banner-sub {
        font-size: 12px;
        opacity: 0.95;
    }

    /* Summary Card (4 Columns) */
    .summary-card-4col {
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 10px;
        padding: 18px 24px;
        margin-bottom: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        display: grid;
        grid-template-columns: 1.2fr 1.3fr 1.5fr 1.2fr;
        gap: 20px;
        align-items: center;
    }
    @media (max-width: 992px) {
        .summary-card-4col {
            grid-template-columns: 1fr 1fr;
        }
    }
    @media (max-width: 576px) {
        .summary-card-4col {
            grid-template-columns: 1fr;
        }
    }
    .summary-col {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .summary-label {
        font-size: 11px;
        color: #7C8B80;
        font-weight: 500;
    }
    .summary-val-reg {
        font-size: 18px;
        font-weight: 700;
        color: #203B2E;
    }
    .summary-val-main {
        font-size: 13px;
        font-weight: 700;
        color: #203B2E;
    }

    /* Ringkasan Hasil Pemeriksaan Card */
    .summary-exam-panel {
        background: #F4F8F5;
        border: 1px solid #E3EAE5;
        border-radius: 10px;
        padding: 16px 24px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }
    .exam-panel-left {
        display: flex;
        flex-direction: column;
        gap: 4px;
        flex: 1;
        min-width: 280px;
    }
    .exam-panel-title {
        font-size: 13px;
        font-weight: 700;
        color: #203B2E;
    }
    .exam-panel-text {
        font-size: 12px;
        color: #6A7C70;
        line-height: 1.4;
    }
    .exam-panel-right {
        display: flex;
        align-items: center;
        gap: 24px;
    }
    .exam-meta-item {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 3px;
    }
    .exam-meta-label {
        font-size: 11px;
        color: #7C8B80;
    }
    .exam-meta-val {
        font-size: 12px;
        font-weight: 700;
        color: #203B2E;
    }
    .exam-meta-val.audit-findings {
        color: #B45309;
    }

    /* Main Grid: 2 Columns */
    .main-grid-catatan {
        display: grid;
        grid-template-columns: 1.25fr 1fr;
        gap: 20px;
        align-items: start;
        margin-bottom: 24px;
    }
    @media (max-width: 992px) {
        .main-grid-catatan {
            grid-template-columns: 1fr;
        }
    }

    /* Card Panels */
    .panel-card {
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 10px;
        padding: 22px 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    .panel-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }
    .panel-card-title {
        font-size: 15px;
        font-weight: 700;
        color: #203B2E;
        margin: 0;
    }
    .pill-counter {
        display: inline-block;
        padding: 3px 9px;
        background: #F3F6F4;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        color: #6A7C70;
    }

    /* Finding Items */
    .findings-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-bottom: 16px;
    }
    .finding-card {
        border: 1px solid #E3EAE5;
        border-radius: 8px;
        padding: 16px;
        background: #FFFFFF;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .finding-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .finding-title {
        font-size: 13px;
        font-weight: 700;
        color: #203B2E;
    }
    .pill-finding-status {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }
    .status-menunggu {
        background-color: #FEF3C7;
        color: #B45309;
    }
    .status-dalam {
        background-color: #FFEDD5;
        color: #C2410C;
    }
    .status-diterima {
        background-color: #EFF6FF;
        color: #1D4ED8;
    }
    .status-sesuai {
        background-color: #EDF5EE;
        color: #166534;
    }
    .finding-body {
        display: flex;
        flex-direction: column;
        gap: 6px;
        font-size: 12px;
        line-height: 1.5;
    }
    .finding-row-bold {
        font-weight: 600;
        color: #203B2E;
    }
    .finding-row-text {
        color: #475569;
        font-weight: 400;
    }
    .finding-footer {
        font-size: 11px;
        color: #7C8B80;
        padding-top: 6px;
        border-top: 1px dashed #EDF1EA;
    }
    .finding-actions {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        flex-wrap: wrap;
    }
    .finding-action-button {
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border: 1px solid #D0DDD5;
        border-radius: 6px;
        background: #FFFFFF;
        color: #203B2E;
        font: inherit;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }
    .finding-action-button:hover {
        background: #F4F7F5;
    }
    .finding-action-button.danger {
        border-color: #FECACA;
        color: #B91C1C;
    }
    .finding-edit-form {
        display: grid;
        gap: 10px;
        width: 100%;
        margin-top: 10px;
    }
    .finding-edit-form input,
    .finding-edit-form select,
    .finding-edit-form textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 9px 10px;
        border: 1px solid #D0DDD5;
        border-radius: 6px;
        font: inherit;
        font-size: 12px;
    }

    /* Acuan Box */
    .acuan-box {
        background: #F4F8F5;
        border: 1px solid #D6E7DC;
        border-radius: 6px;
        padding: 12px 16px;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    .acuan-title {
        font-size: 12px;
        font-weight: 700;
        color: #203B2E;
    }
    .acuan-desc {
        font-size: 11px;
        color: #6A7C70;
    }

    /* Form Tambah Catatan */
    .form-group-catatan {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 16px;
    }
    .form-label-catatan {
        font-size: 12px;
        font-weight: 600;
        color: #203B2E;
    }
    .form-select-catatan {
        height: 40px;
        padding: 0 14px;
        border: 1px solid #E3EAE5;
        border-radius: 7px;
        font-family: inherit;
        font-size: 12px;
        color: #203B2E;
        background: #FFFFFF;
        outline: none;
        cursor: pointer;
        transition: border-color 0.15s;
    }
    .form-select-catatan:focus {
        border-color: #103F35;
    }
    .form-textarea-catatan {
        width: 100%;
        min-height: 85px;
        border: 1px solid #E3EAE5;
        border-radius: 7px;
        padding: 10px 14px;
        font-family: inherit;
        font-size: 12px;
        color: #203B2E;
        background: #FFFFFF;
        outline: none;
        resize: vertical;
        line-height: 1.5;
        transition: border-color 0.15s;
    }
    .form-textarea-catatan:focus {
        border-color: #103F35;
    }
    .form-footer-info {
        font-size: 11px;
        color: #7C8B80;
        margin-bottom: 18px;
    }
    .form-action-row {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
    }
    .btn-batal {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 18px;
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        color: #203B2E;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.15s;
    }
    .btn-batal:hover {
        background: #F6F8F6;
        border-color: #CBD9D0;
    }
    .btn-simpan-catatan {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 20px;
        background-color: #103F35;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        color: #FFFFFF;
        cursor: pointer;
        transition: background-color 0.15s;
    }
    .btn-simpan-catatan:hover {
        background-color: #0B2B24;
    }

    /* Modal Konfirmasi Penyimpanan (Frame 17.1) */
    .modal-backdrop-custom {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(16, 63, 53, 0.45);
        z-index: 1050;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .modal-backdrop-custom.active {
        display: flex;
    }
    .modal-box-card {
        background: #FFFFFF;
        border-radius: 12px;
        max-width: 480px;
        width: 100%;
        box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        overflow: hidden;
    }
    .modal-header-section {
        padding: 20px 24px 12px 24px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
    }
    .modal-mini-title {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.05em;
        color: #7C8B80;
        text-transform: uppercase;
        margin-bottom: 6px;
    }
    .modal-main-heading {
        font-size: 18px;
        font-weight: 700;
        color: #203B2E;
        margin: 0 0 6px 0;
    }
    .modal-sub-desc {
        font-size: 12px;
        color: #6A7C70;
        margin: 0;
        line-height: 1.4;
    }
    .modal-close-btn {
        background: none;
        border: none;
        color: #7C8B80;
        cursor: pointer;
        padding: 4px;
    }
    .modal-body-section {
        padding: 0 24px 20px 24px;
    }
    .modal-preview-box {
        background: #F9FAF9;
        border: 1px solid #EDF1EA;
        border-radius: 8px;
        padding: 14px 16px;
        margin-bottom: 14px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .modal-preview-label {
        font-size: 11px;
        color: #7C8B80;
        font-weight: 500;
    }
    .modal-preview-category {
        font-size: 13px;
        font-weight: 700;
        color: #203B2E;
    }
    .modal-preview-text {
        font-size: 12px;
        color: #475569;
        line-height: 1.4;
    }
    .modal-preview-status {
        font-size: 11px;
        font-weight: 600;
        color: #B45309;
        margin-top: 4px;
    }
    .modal-status-note {
        font-size: 11px;
        color: #7C8B80;
        line-height: 1.4;
    }
    .modal-footer-section {
        padding: 14px 24px;
        background: #F9FAF9;
        border-top: 1px solid #EDF1EA;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }
</style>
@endsection

@section('content')

{{-- Breadcrumbs --}}
<div class="breadcrumb-row">
    <a href="{{ route('auditor.catatan.index') }}">Daftar Catatan Perbaikan</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('auditor.pemeriksaan.show', $penugasan->id_penugasan) }}">Pemeriksaan Audit</a>
    <span class="breadcrumb-separator">/</span>
    <span>Catatan Perbaikan</span>
</div>

{{-- Page Header --}}
<div class="page-header-row">
    <div>
        <h1 class="page-title">Catatan Perbaikan</h1>
    </div>
    <div>
        <span class="pill-status-header">Perlu Perbaikan</span>
    </div>
</div>

{{-- Banner Notifikasi --}}
@if(session('db_error'))
    {{-- Frame 17.2: Gagal Menyimpan --}}
    <div class="alert-banner red">
        <div>
            <div class="alert-banner-title">Catatan perbaikan gagal disimpan</div>
            <div class="alert-banner-sub">Catatan belum tersimpan. Isi formulir tetap dipertahankan.</div>
        </div>
    </div>
@elseif(session('success'))
    <div class="alert-banner green">
        <div>
            <div class="alert-banner-title">{{ session('success') }}</div>
        </div>
    </div>
@endif
@if(session('error'))
    <div class="alert-banner red">
        <div class="alert-banner-title">{{ session('error') }}</div>
    </div>
@endif
@if($errors->any())
    <div class="alert-banner red">
        <div>
            <div class="alert-banner-title">Perubahan temuan belum tersimpan</div>
            <div class="alert-banner-sub">{{ $errors->first() }}</div>
        </div>
    </div>
@endif

@if(session('warning_notif'))
    <div class="alert-banner amber">
        <div>
            <div class="alert-banner-title">Peringatan Notifikasi</div>
            <div class="alert-banner-sub">{{ session('warning_notif') }}</div>
        </div>
    </div>
@endif

{{-- Ringkasan Pengajuan (4 Kolom) --}}
<div class="summary-card-4col">
    <div class="summary-col">
        <span class="summary-label">Nomor pengajuan</span>
        <span class="summary-val-reg">{{ $penugasan->nomor_pengajuan }}</span>
    </div>
    <div class="summary-col">
        <span class="summary-label">Pelaku usaha</span>
        <span class="summary-val-main">{{ $penugasan->nama_usaha }}</span>
    </div>
    <div class="summary-col">
        <span class="summary-label">Produk</span>
        <span class="summary-val-main">
            @forelse($produkList as $produk)
                {{ $produk->nama_produk }}@unless($loop->last), @endunless
            @empty
                —
            @endforelse
        </span>
    </div>
    <div class="summary-col">
        <span class="summary-label">Auditor pencatat</span>
        <span class="summary-val-main">{{ $user->nama_lengkap ?? $user->name ?? 'Ahmad Fauzi' }}</span>
    </div>
</div>

{{-- Ringkasan Hasil Pemeriksaan --}}
<div class="summary-exam-panel">
    <div class="exam-panel-left">
        <span class="exam-panel-title">Ringkasan hasil pemeriksaan</span>
        <span class="exam-panel-text">
            {{ $pemeriksaan->catatan_pemeriksaan ?? 'Dokumen lengkap. Ditemukan ketidaksesuaian pada bahan dan proses produksi.' }}
        </span>
    </div>
    <div class="exam-panel-right">
        <div class="exam-meta-item">
            <span class="exam-meta-label">Tanggal pemeriksaan</span>
            <span class="exam-meta-val">
                {{ \App\Http\Controllers\AuditorCatatanController::formatTanggalPanjang($pemeriksaan->tanggal_pemeriksaan ?? now()) }}
            </span>
        </div>
        <div class="exam-meta-item">
            <span class="exam-meta-label">Hasil audit</span>
            <span class="exam-meta-val audit-findings">
                {{ $catatanList->count() }} temuan tercatat
            </span>
        </div>
    </div>
</div>

{{-- Grid 2 Kolom: Daftar Temuan & Form Tambah Catatan --}}
<div class="main-grid-catatan">
    {{-- Kolom Kiri: Daftar Temuan Ketidaksesuaian --}}
    <div class="panel-card">
        <div class="panel-card-header">
            <h3 class="panel-card-title">Daftar Temuan Ketidaksesuaian</h3>
            <span class="pill-counter">{{ $catatanList->count() }} catatan</span>
        </div>

        <div class="findings-list">
            @forelse($catatanList as $index => $catatan)
                <div class="finding-card">
                    <div class="finding-header">
                        <span class="finding-title">
                            {{ sprintf('%02d', $index + 1) }} {{ $catatan->kategori_temuan }}
                        </span>
                        @php
                            $statusPillClass = 'status-menunggu';
                            if ($catatan->status_tindak_lanjut === 'Dalam Perbaikan') {
                                $statusPillClass = 'status-dalam';
                            } elseif ($catatan->status_tindak_lanjut === 'Revisi Diterima') {
                                $statusPillClass = 'status-diterima';
                            } elseif ($catatan->status_tindak_lanjut === 'Sudah Sesuai') {
                                $statusPillClass = 'status-sesuai';
                            }
                        @endphp
                        <span class="pill-finding-status {{ $statusPillClass }}">
                            {{ $catatan->status_tindak_lanjut }}
                        </span>
                    </div>

                    <div class="finding-body">
                        <div>
                            <span class="finding-row-bold">Ketidaksesuaian:</span>
                            <span class="finding-row-text">{{ $catatan->detail_ketidaksesuaian }}</span>
                        </div>
                        <div>
                            <span class="finding-row-bold">Instruksi:</span>
                            <span class="finding-row-text">{{ $catatan->instruksi_perbaikan }}</span>
                        </div>
                    </div>

                    <div class="finding-footer">
                        Dicatat {{ \App\Http\Controllers\AuditorCatatanController::formatTanggalPanjang($catatan->tanggal_pencatatan) }} • {{ $user->nama_lengkap ?? $user->name ?? 'Ahmad Fauzi' }}
                    </div>

                    <div class="finding-actions">
                        <details>
                            <summary class="finding-action-button">Edit temuan</summary>
                            <form class="finding-edit-form" method="POST" action="{{ route('auditor.catatan.update', [$penugasan->id_penugasan, $catatan->id_catatan]) }}">
                                @csrf
                                @method('PUT')
                                @php
                                    $editCategory = old('kategori_temuan_' . $catatan->id_catatan, $catatan->kategori_temuan);
                                    $knownCategories = ['Dokumen pendukung', 'Bahan dan komposisi', 'Proses produksi', 'Produk', 'Kemasan', 'Lainnya'];
                                @endphp
                                <select name="kategori_temuan_{{ $catatan->id_catatan }}" required>
                                    @foreach($knownCategories as $kategori)
                                        <option value="{{ $kategori }}" {{ $editCategory === $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                                    @endforeach
                                    @if(!in_array($editCategory, $knownCategories, true))
                                        <option value="{{ $editCategory }}" selected>{{ $editCategory }}</option>
                                    @endif
                                </select>
                                <textarea name="detail_ketidaksesuaian_{{ $catatan->id_catatan }}" rows="3" maxlength="5000" required>{{ old('detail_ketidaksesuaian_' . $catatan->id_catatan, $catatan->detail_ketidaksesuaian) }}</textarea>
                                <textarea name="instruksi_perbaikan_{{ $catatan->id_catatan }}" rows="3" maxlength="5000" required>{{ old('instruksi_perbaikan_' . $catatan->id_catatan, $catatan->instruksi_perbaikan) }}</textarea>
                                <button type="submit" class="finding-action-button">Simpan perubahan</button>
                            </form>
                        </details>
                        <form method="POST" action="{{ route('auditor.catatan.destroy', [$penugasan->id_penugasan, $catatan->id_catatan]) }}" onsubmit="return confirm('Hapus temuan ini dari daftar aktif? Riwayat dan berkas terkait tetap disimpan.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="finding-action-button danger">Hapus temuan</button>
                        </form>
                    </div>
                </div>
            @empty
                <div style="text-align: center; color: #7C8B80; padding: 32px 16px; font-size: 12px; border: 1px dashed #E3EAE5; border-radius: 8px;">
                    Belum ada catatan temuan perbaikan yang ditambahkan.
                </div>
            @endforelse
        </div>

        {{-- Acuan Pemeriksaan Ulang Box --}}
        <div class="acuan-box">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                <div>
                    <span class="acuan-title">Acuan pemeriksaan ulang</span>
                    <span class="acuan-desc">Catatan tersimpan digunakan untuk memeriksa bukti dan hasil perbaikan.</span>
                </div>
                <a href="{{ $urlDokumenRevisi ?? route('auditor.revisi.show', $penugasan->id_penugasan) }}" style="display: inline-flex; align-items: center; gap: 4px; font-size: 11px; font-weight: 600; color: #103F35; text-decoration: none; padding: 5px 12px; background: #FFFFFF; border: 1px solid #D6E7DC; border-radius: 6px;">
                    Dokumen Revisi &rarr;
                </a>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Tambah Catatan Perbaikan --}}
    <div class="panel-card">
        <div style="margin-bottom: 18px;">
            <h3 class="panel-card-title" style="margin-bottom: 4px;">Tambah Catatan Perbaikan</h3>
            <span style="font-size: 12px; color: #7C8B80;">Catat temuan berdasarkan hasil pemeriksaan.</span>
        </div>

        <form id="formTambahCatatan" method="POST" action="{{ route('auditor.catatan.store', $penugasan->id_penugasan) }}">
            @csrf

            {{-- Kategori Temuan --}}
            <div class="form-group-catatan">
                <label class="form-label-catatan">Kategori temuan *</label>
                <select name="kategori_temuan" id="kategoriTemuanSelect" class="form-select-catatan" required>
                    <option value="Dokumen pendukung" {{ old('kategori_temuan') === 'Dokumen pendukung' ? 'selected' : '' }}>Dokumen pendukung</option>
                    <option value="Bahan dan komposisi" {{ old('kategori_temuan') === 'Bahan dan komposisi' ? 'selected' : '' }}>Bahan dan komposisi</option>
                    <option value="Proses produksi" {{ old('kategori_temuan') === 'Proses produksi' ? 'selected' : '' }}>Proses produksi</option>
                    <option value="Produk" {{ old('kategori_temuan') === 'Produk' ? 'selected' : '' }}>Produk</option>
                    <option value="Kemasan" {{ old('kategori_temuan') === 'Kemasan' ? 'selected' : '' }}>Kemasan</option>
                    <option value="Lainnya" {{ old('kategori_temuan') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>

            {{-- Detail Ketidaksesuaian --}}
            <div class="form-group-catatan">
                <label class="form-label-catatan">Detail ketidaksesuaian *</label>
                <textarea name="detail_ketidaksesuaian" id="detailKetidaksesuaianInput" class="form-textarea-catatan" rows="3" placeholder="Sertifikat halal pemasok minyak goreng telah berakhir pada 31 Oktober 2026." required>{{ old('detail_ketidaksesuaian') }}</textarea>
            </div>

            {{-- Instruksi Perbaikan --}}
            <div class="form-group-catatan">
                <label class="form-label-catatan">Instruksi perbaikan *</label>
                <textarea name="instruksi_perbaikan" id="instruksiPerbaikanInput" class="form-textarea-catatan" rows="3" placeholder="Unggah sertifikat halal pemasok yang masih berlaku melalui dokumen perbaikan." required>{{ old('instruksi_perbaikan') }}</textarea>
            </div>

            {{-- Footer Info --}}
            <div class="form-footer-info">
                Dicatat otomatis: {{ \App\Http\Controllers\AuditorCatatanController::formatTanggalPanjang(now()) }} • {{ $user->nama_lengkap ?? $user->name ?? 'Ahmad Fauzi' }}
            </div>

            {{-- Action Buttons --}}
            <div class="form-action-row">
                <a href="{{ route('auditor.catatan.show', $penugasan->id_penugasan) }}" class="btn-batal">
                    Batal
                </a>
                <button type="button" class="btn-simpan-catatan" onclick="openModalKonfirmasi()">
                    @if(session('db_error'))
                        Coba Simpan Lagi
                    @else
                        Simpan Catatan
                    @endif
                </button>
            </div>
        </form>
    </div>
</div>

{{-- =========================================================
     MODAL KONFIRMASI SIMPAN CATATAN PERBAIKAN (FRAME 17.1)
     ========================================================= --}}
<div class="modal-backdrop-custom" id="modalKonfirmasiCatatan">
    <div class="modal-box-card">
        <div class="modal-header-section">
            <div>
                <div class="modal-mini-title">KONFIRMASI PENYIMPANAN</div>
                <h3 class="modal-main-heading">Simpan Catatan Perbaikan?</h3>
                <p class="modal-sub-desc">Pastikan detail ketidaksesuaian dan instruksi perbaikan sudah sesuai dengan hasil pemeriksaan.</p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeModalCatatan()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <div class="modal-body-section">
            <div class="modal-preview-box">
                <span class="modal-preview-label">Kategori temuan</span>
                <span class="modal-preview-category" id="modalKategoriText">Dokumen pendukung</span>
                <div class="modal-preview-text" id="modalDetailText">
                    Sertifikat halal pemasok minyak goreng telah berakhir pada 31 Oktober 2026.
                </div>
                <div class="modal-preview-status">
                    Status tindak lanjut: Menunggu Perbaikan
                </div>
            </div>

            <div class="modal-status-note">
                Status berubah menjadi Perlu Perbaikan dan notifikasi dikirim.
            </div>
        </div>

        <div class="modal-footer-section">
            <button type="button" class="btn-batal" onclick="closeModalCatatan()">Batal</button>
            <button type="button" class="btn-simpan-catatan" onclick="submitFormCatatan()">Ya, Simpan Catatan</button>
        </div>
    </div>
</div>

@endsection

@section('extra-js')
<script>
    function openModalKonfirmasi() {
        const selectKat = document.getElementById('kategoriTemuanSelect');
        const detailInput = document.getElementById('detailKetidaksesuaianInput');
        const instruksiInput = document.getElementById('instruksiPerbaikanInput');

        const katVal = selectKat.value;
        const detailVal = detailInput.value.trim();
        const instruksiVal = instruksiInput.value.trim();

        if (!detailVal) {
            detailInput.focus();
            alert('Detail ketidaksesuaian wajib diisi.');
            return;
        }

        if (!instruksiVal) {
            instruksiInput.focus();
            alert('Instruksi perbaikan wajib diisi.');
            return;
        }

        document.getElementById('modalKategoriText').innerText = katVal;
        document.getElementById('modalDetailText').innerText = detailVal;

        document.getElementById('modalKonfirmasiCatatan').classList.add('active');
    }

    function closeModalCatatan() {
        document.getElementById('modalKonfirmasiCatatan').classList.remove('active');
    }

    function submitFormCatatan() {
        document.getElementById('formTambahCatatan').submit();
    }

    // Escape listener
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModalCatatan();
        }
    });
</script>
@endsection
