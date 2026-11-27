@extends('layouts.dashboard')

@section('title', 'Dokumen Revisi • SI-HALAL LPH UINSA')

@section('extra-css')
<style>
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

    /* Page Header */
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
    .pill-counter-header {
        display: inline-flex;
        align-items: center;
        padding: 5px 14px;
        background-color: #FEF3C7;
        color: #B45309;
        font-size: 11px;
        font-weight: 600;
        border-radius: 12px;
    }

    /* Info Card (4 Columns) */
    .info-card-4col {
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 10px;
        padding: 18px 24px;
        margin-bottom: 16px;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    @media (max-width: 900px) {
        .info-card-4col {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 500px) {
        .info-card-4col {
            grid-template-columns: 1fr;
        }
    }
    .info-col {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .info-label {
        font-size: 11px;
        color: #6A7C70;
    }
    .info-val {
        font-size: 15px;
        font-weight: 700;
        color: #203B2E;
    }

    /* Action Banner Bar */
    .action-banner-bar {
        background-color: #EDF5EE;
        border: 1px solid #D6E7DC;
        border-radius: 8px;
        padding: 12px 20px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }
    .action-banner-text {
        font-size: 13px;
        color: #203B2E;
        font-weight: 500;
    }
    .action-banner-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .btn-upload-trigger {
        background-color: #103F35;
        color: #FFFFFF;
        border: none;
        border-radius: 6px;
        padding: 9px 20px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background-color 0.15s ease;
    }
    .btn-upload-trigger:hover {
        background-color: #0c3028;
    }
    .btn-next-action {
        background-color: #FFFFFF;
        color: #203B2E;
        border: 1px solid #D0DDD5;
        border-radius: 6px;
        padding: 9px 20px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.15s ease;
    }
    .btn-next-action:hover {
        background-color: #F4F7F5;
        border-color: #103F35;
    }

    /* 2-Column Main Layout */
    .main-grid-revisi {
        display: grid;
        grid-template-columns: 1.25fr 1fr;
        gap: 20px;
        align-items: start;
        margin-bottom: 24px;
    }
    @media (max-width: 992px) {
        .main-grid-revisi {
            grid-template-columns: 1fr;
        }
    }

    /* Card Panels */
    .panel-box {
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 10px;
        padding: 22px 24px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    .panel-box-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }
    .panel-box-title {
        font-size: 15px;
        font-weight: 700;
        color: #203B2E;
        margin: 0;
    }
    .panel-box-meta {
        font-size: 11px;
        color: #6A7C70;
    }
    .pill-rev-tag {
        display: inline-block;
        padding: 3px 10px;
        background: #F3F6F4;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        color: #6A7C70;
    }

    /* Findings / Catatan Items */
    .finding-item-box {
        background: #FAFCFA;
        border: 1px solid #EDF1EA;
        border-radius: 8px;
        padding: 14px 16px;
        margin-bottom: 12px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .finding-item-title {
        font-size: 12px;
        font-weight: 700;
        color: #203B2E;
    }
    .finding-item-desc {
        font-size: 12px;
        color: #475569;
        line-height: 1.5;
    }

    /* Table Dokumen Revisi */
    .table-revisi {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }
    .table-revisi th {
        background-color: #FAFCFA;
        color: #6A7C70;
        font-weight: 600;
        padding: 10px 12px;
        text-align: left;
        border-bottom: 1px solid #EAEFEA;
        font-size: 11px;
    }
    .table-revisi td {
        padding: 12px;
        border-bottom: 1px solid #EAEFEA;
        vertical-align: middle;
        color: #203B2E;
    }
    .badge-doc-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }
    .badge-doc-menunggu {
        background-color: #FFF8EE;
        color: #B45309;
        border: 1px solid #FDE68A;
    }
    .badge-doc-sesuai {
        background-color: #ECFDF5;
        color: #047857;
        border: 1px solid #D1FAE5;
    }
    .badge-doc-perbaikan {
        background-color: #FEF2F2;
        color: #DC2626;
        border: 1px solid #FCA5A5;
    }
    .btn-preview-doc {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
        text-decoration: none;
        display: inline-block;
    }
    .btn-preview-doc.active {
        background-color: #103F35;
        color: #FFFFFF;
        border: 1px solid #103F35;
    }
    .btn-preview-doc.inactive {
        background-color: #FFFFFF;
        color: #203B2E;
        border: 1px solid #D0DDD5;
    }
    .btn-preview-doc.inactive:hover {
        background-color: #F4F7F5;
        border-color: #103F35;
    }

    /* Right Panel: Detail Dokumen Preview */
    .doc-meta-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 14px;
        font-size: 12px;
    }
    .doc-tabs-bar {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
    }
    .doc-tab-btn {
        padding: 5px 12px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        border: none;
    }
    .doc-tab-btn.active {
        background-color: #103F35;
        color: #FFFFFF;
    }
    .doc-tab-btn.inactive {
        background-color: #EAEFEA;
        color: #6A7C70;
    }

    /* Simulated Paper Preview */
    .paper-preview-card {
        background: #FFFFFF;
        border: 1px solid #DDE5E0;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        margin-bottom: 14px;
    }
    .paper-header {
        border-bottom: 1px solid #EAEFEA;
        padding-bottom: 12px;
        margin-bottom: 14px;
    }
    .paper-company {
        font-size: 10px;
        font-weight: 700;
        color: #6A7C70;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
    .paper-title {
        font-size: 14px;
        font-weight: 700;
        color: #203B2E;
        margin: 4px 0 2px 0;
    }
    .paper-sub {
        font-size: 11px;
        color: #6A7C70;
    }
    .paper-date-badge {
        font-size: 10px;
        color: #B45309;
        margin-top: 4px;
        display: inline-block;
    }
    .paper-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
        margin-bottom: 14px;
    }
    .paper-table th {
        background-color: #EDF5EE;
        color: #203B2E;
        font-weight: 600;
        padding: 7px 10px;
        text-align: left;
    }
    .paper-table td {
        padding: 8px 10px;
        border-bottom: 1px solid #F0F4F1;
        color: #203B2E;
    }
    .paper-table tr.highlighted td {
        background-color: #FFFDF8;
    }
    .paper-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 10px;
        color: #8A9E92;
        padding-top: 8px;
        border-top: 1px dashed #EAEFEA;
    }

    /* Modal Backdrop and Card */
    .modal-overlay-custom {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(16, 63, 53, 0.5);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .modal-overlay-custom.active {
        display: flex;
    }
    .modal-dialog-white {
        background: #FFFFFF;
        border-radius: 12px;
        max-width: 520px;
        width: 100%;
        padding: 28px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
        box-sizing: border-box;
    }
    .modal-tag-amber {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.6px;
        color: #B45309;
        margin-bottom: 6px;
        text-transform: uppercase;
    }
    .modal-h2-title {
        font-size: 20px;
        font-weight: 700;
        color: #203B2E;
        margin: 0 0 4px 0;
    }
    .modal-sub-p {
        font-size: 12px;
        color: #6A7C70;
        margin: 0 0 16px 0;
    }
    .modal-readonly-box {
        background: #FAFCFA;
        border: 1px solid #E3EAE5;
        border-radius: 6px;
        padding: 10px 14px;
        font-size: 12px;
        font-weight: 600;
        color: #203B2E;
        margin-bottom: 16px;
    }

    /* Modal Form Inputs */
    .form-group-modal {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 16px;
    }
    .form-label-modal {
        font-size: 12px;
        font-weight: 600;
        color: #203B2E;
    }
    .form-select-modal, .form-input-modal {
        height: 40px;
        padding: 0 12px;
        border: 1px solid #E3EAE5;
        border-radius: 6px;
        font-family: inherit;
        font-size: 12px;
        color: #203B2E;
        background: #FFFFFF;
        outline: none;
    }
    .form-select-modal:focus, .form-input-modal:focus, .form-textarea-modal:focus {
        border-color: #103F35;
    }
    .form-textarea-modal {
        padding: 10px 12px;
        border: 1px solid #E3EAE5;
        border-radius: 6px;
        font-family: inherit;
        font-size: 12px;
        color: #203B2E;
        background: #FFFFFF;
        outline: none;
        resize: vertical;
    }

    /* Custom File Picker Box (Frame 18.1, 18.4) */
    .file-picker-card {
        border: 1px solid #E3EAE5;
        border-radius: 8px;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: #FFFFFF;
    }
    .file-picker-card.has-error {
        border-color: #FDE68A;
        background: #FFFDF8;
    }
    .file-picker-meta {
        display: flex;
        flex-direction: column;
        gap: 3px;
        overflow: hidden;
    }
    .file-picker-name {
        font-size: 12px;
        font-weight: 600;
        color: #203B2E;
        white-space: nowrap;
        text-overflow: ellipsis;
        overflow: hidden;
    }
    .file-picker-sub {
        font-size: 11px;
        color: #6A7C70;
    }
    .btn-choose-file {
        background: #FFFFFF;
        border: 1px solid #D0DDD5;
        border-radius: 6px;
        padding: 6px 14px;
        font-size: 11px;
        font-weight: 600;
        color: #203B2E;
        cursor: pointer;
        white-space: nowrap;
    }
    .btn-choose-file:hover {
        background: #F4F7F5;
        border-color: #103F35;
    }

    /* Validation & Error Banners in Modal */
    .banner-modal-warn {
        background-color: #FEF9EE;
        border: 1px solid #FDE68A;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 16px;
    }
    .banner-modal-warn-title {
        font-size: 12px;
        font-weight: 700;
        color: #B45309;
        margin-bottom: 2px;
    }
    .banner-modal-warn-desc {
        font-size: 11px;
        color: #92400E;
    }

    .banner-modal-danger {
        background-color: #FEF2F2;
        border: 1px solid #FCA5A5;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 16px;
    }
    .banner-modal-danger-title {
        font-size: 12px;
        font-weight: 700;
        color: #DC2626;
        margin-bottom: 2px;
    }
    .banner-modal-danger-desc {
        font-size: 11px;
        color: #B91C1C;
    }

    /* Modal Action Buttons */
    .modal-actions-row {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        margin-top: 20px;
    }
    .btn-modal-cancel {
        background: #FFFFFF;
        border: 1px solid #D0DDD5;
        color: #203B2E;
        padding: 9px 20px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-modal-cancel:hover {
        background: #F4F7F5;
    }
    .btn-modal-submit {
        background-color: #103F35;
        border: none;
        color: #FFFFFF;
        padding: 9px 24px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .btn-modal-submit:hover:not(:disabled) {
        background-color: #0c3028;
    }
    .btn-modal-submit:disabled {
        background-color: #CBD5E1;
        cursor: not-allowed;
    }
</style>
@endsection

@section('content')

    {{-- 1. Breadcrumbs --}}
    <div class="breadcrumb-row">
        <a href="{{ route('auditor.penugasan') }}">Penugasan Saya</a>
        <span class="breadcrumb-separator">/</span>
        <a href="{{ route('auditor.catatan.show', $penugasan->id_penugasan) }}">Catatan Perbaikan</a>
        <span class="breadcrumb-separator">/</span>
        <span style="color: #203B2E; font-weight: 600;">Dokumen Revisi</span>
    </div>

    {{-- 2. Page Header --}}
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Dokumen Revisi</h1>
        </div>
        <div>
            <span class="pill-counter-header">
                {{ $totalDokumenRevisi }} dokumen revisi
            </span>
        </div>
    </div>

    {{-- Banner Notifikasi Sesi --}}
    @if(session('success'))
        <div style="background-color: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; border-radius: 8px; padding: 12px 18px; margin-bottom: 20px; font-size: 13px; font-weight: 500;">
            {{ session('success') }}
        </div>
    @endif
    @if(session('warning_notif'))
        <div style="background-color: #FFFBEB; border: 1px solid #FDE68A; color: #92400E; border-radius: 8px; padding: 12px 18px; margin-bottom: 20px; font-size: 13px; font-weight: 500;">
            {{ session('warning_notif') }}
        </div>
    @endif
    @if(session('db_error') && !session('upload_failed'))
        <div style="background-color: #FDE8E8; border: 1px solid #F8B4B4; color: #9B1C1C; border-radius: 8px; padding: 12px 18px; margin-bottom: 20px; font-size: 13px; font-weight: 500;">
            {{ session('db_error') }}
        </div>
    @endif

    {{-- 3. Identitas Pengajuan Card (4 Kolom - Frame 18) --}}
    <div class="info-card-4col">
        <div class="info-col">
            <span class="info-label">Nomor pengajuan</span>
            <span class="info-val">{{ $penugasan->nomor_pengajuan }}</span>
        </div>
        <div class="info-col">
            <span class="info-label">Pelaku usaha</span>
            <span class="info-val">{{ $penugasan->nama_usaha }}</span>
        </div>
        <div class="info-col">
            <span class="info-label">Produk</span>
            <span class="info-val">{{ $firstProduk->nama_produk ?? 'Keripik pisang original' }}</span>
        </div>
        <div class="info-col">
            <span class="info-label">Auditor pencatat</span>
            <span class="info-val">{{ $penugasan->nama_auditor ?? $user->nama }}</span>
        </div>
    </div>

    {{-- 4. Action Banner Bar (Frame 18) --}}
    <div class="action-banner-bar">
        <div class="action-banner-text">
            Auditor mengunggah dokumen revisi yang diterima LPH.
        </div>
        <div class="action-banner-actions">
            <button type="button" class="btn-upload-trigger" onclick="openModalUnggah()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="17 8 12 3 7 8"></polyline>
                    <line x1="12" y1="3" x2="12" y2="15"></line>
                </svg>
                Unggah Dokumen Revisi
            </button>
            <a href="{{ route('auditor.ulang.show', $penugasan->id_penugasan) }}" class="btn-next-action">
                Lanjut ke Pemeriksaan Ulang
            </a>
        </div>
    </div>

    {{-- 5. Main 2-Column Grid Layout (Frame 18) --}}
    <div class="main-grid-revisi">

        {{-- KOLOM KIRI: Catatan Perbaikan & Daftar Dokumen Revisi --}}
        <div>
            {{-- Panel 1: Catatan Perbaikan Sebelumnya --}}
            <div class="panel-box">
                <div class="panel-box-header">
                    <h3 class="panel-box-title">Catatan Perbaikan Sebelumnya</h3>
                    <span class="panel-box-meta">
                        {{ \App\Http\Controllers\AuditorDokumenRevisiController::formatTanggalIndonesia($pemeriksaan->tanggal_pemeriksaan ?? now()) }} • {{ $penugasan->nama_auditor ?? $user->nama }}
                    </span>
                </div>

                @forelse($catatanList as $index => $cat)
                    <div class="finding-item-box">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span class="finding-item-title">
                                {{ sprintf('%02d', $index + 1) }} {{ $cat->kategori_temuan }}
                            </span>
                            @if($cat->status_tindak_lanjut === 'Revisi Diterima')
                                <span class="badge-doc-status badge-doc-sesuai">Revisi Diterima</span>
                            @elseif($cat->status_tindak_lanjut === 'Sudah Sesuai')
                                <span class="badge-doc-status badge-doc-sesuai">Sudah Sesuai</span>
                            @elseif($cat->status_tindak_lanjut === 'Dalam Perbaikan')
                                <span class="badge-doc-status badge-doc-menunggu">Dalam Perbaikan</span>
                            @else
                                <span class="badge-doc-status badge-doc-menunggu">Menunggu Perbaikan</span>
                            @endif
                        </div>
                        <div class="finding-item-desc">
                            {{ $cat->detail_ketidaksesuaian }}. {{ $cat->instruksi_perbaikan }}
                        </div>
                    </div>
                @empty
                    <div style="font-size: 12px; color: #6A7C70; padding: 12px 0;">
                        Belum ada catatan perbaikan untuk pengajuan ini.
                    </div>
                @endforelse
            </div>

            {{-- Panel 2: Daftar Dokumen Revisi --}}
            <div class="panel-box">
                <div class="panel-box-header">
                    <h3 class="panel-box-title">Daftar Dokumen Revisi</h3>
                    <span class="pill-rev-tag">Revisi 01</span>
                </div>
                <div style="font-size: 11px; color: #6A7C70; margin-bottom: 16px;">
                    Versi revisi ditampilkan terpisah dari dokumen awal.
                </div>

                @if($dokumenRevisiList->isEmpty())
                    <div style="text-align: center; padding: 36px 16px; color: #6A7C70; font-size: 12px;">
                        Belum ada dokumen revisi yang diunggah. Klik tombol <strong>Unggah Dokumen Revisi</strong> di atas untuk menambahkan.
                    </div>
                @else
                    <div style="overflow-x: auto;">
                        <table class="table-revisi">
                            <thead>
                                <tr>
                                    <th>Nama dokumen / Keterangan</th>
                                    <th>Diperbarui</th>
                                    <th>Status dokumen</th>
                                    <th style="text-align: right;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dokumenRevisiList as $doc)
                                    @php
                                        $isActive = ($activeDoc && $activeDoc->id_dokumen_revisi == $doc->id_dokumen_revisi);
                                    @endphp
                                    <tr style="{{ $isActive ? 'background-color: #FAFCFA;' : '' }}">
                                        <td>
                                            <div style="font-weight: 600; color: #203B2E; margin-bottom: 2px;">
                                                {{ $doc->nama_dokumen }} • Revisi {{ sprintf('%02d', $doc->revisi_ke) }}
                                            </div>
                                            <div style="font-size: 11px; color: #6A7C70;">
                                                {{ $doc->keterangan_revisi }}
                                                @if(!empty($doc->kategori_temuan))
                                                    • {{ $doc->kategori_temuan }}
                                                @endif
                                            </div>
                                        </td>
                                        <td style="color: #6A7C70; white-space: nowrap;">
                                            {{ \App\Http\Controllers\AuditorDokumenRevisiController::formatTanggalSingkat($doc->tanggal_unggah) }}
                                        </td>
                                        <td style="white-space: nowrap;">
                                            @if($doc->status_dokumen_revisi === 'Sudah Diperiksa')
                                                <span class="badge-doc-status badge-doc-sesuai">Sudah Diperiksa</span>
                                            @elseif($doc->status_dokumen_revisi === 'Perlu Perbaikan Kembali')
                                                <span class="badge-doc-status badge-doc-perbaikan">Perlu Perbaikan Kembali</span>
                                            @else
                                                <span class="badge-doc-status badge-doc-menunggu">Menunggu Pemeriksaan</span>
                                            @endif
                                        </td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <button type="button"
                                                    class="btn-preview-doc {{ $isActive ? 'active' : 'inactive' }}"
                                                    onclick="openModalPratinjau('{{ addslashes($doc->nama_file ?? $doc->nama_dokumen) }}', '{{ $doc->ukuran_file ?? 245 }} KB', '{{ addslashes($doc->nama_dokumen) }}', '{{ \App\Http\Controllers\AuditorDokumenRevisiController::formatTanggalIndonesia($doc->tanggal_unggah) }}', '{{ addslashes($user->nama) }}')">
                                                Pratinjau Dokumen
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- KOLOM KANAN: Detail Dokumen & Pratinjau Lembar Dokumen (Frame 18) --}}
        <div>
            <div class="panel-box">
                <div class="panel-box-header">
                    <h3 class="panel-box-title">Detail Dokumen</h3>
                    <span class="pill-rev-tag">Versi revisi</span>
                </div>

                {{-- Metadata Dokumen --}}
                <div class="doc-meta-grid">
                    <div>
                        <div style="font-size: 11px; color: #6A7C70; margin-bottom: 2px;">Nama berkas</div>
                        <div style="font-size: 13px; font-weight: 700; color: #203B2E; word-break: break-all;">
                            {{ $activeDoc->nama_file ?? 'daftar_bahan_revisi_01.pdf' }}
                        </div>
                    </div>
                    <div>
                        <div style="font-size: 11px; color: #6A7C70; margin-bottom: 2px;">Diunggah oleh</div>
                        <div style="font-size: 13px; font-weight: 600; color: #203B2E;">
                            {{ $user->nama }}
                        </div>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <div style="font-size: 11px; color: #6A7C70; margin-bottom: 2px;">Tanggal unggah</div>
                        <div style="font-size: 12px; color: #203B2E;">
                            {{ $activeDoc ? \App\Http\Controllers\AuditorDokumenRevisiController::formatTanggalLengkap($activeDoc->tanggal_unggah) : '23 November 2026 • 09.15 WIB' }}
                        </div>
                    </div>
                </div>

                {{-- Tabs Versi Dokumen --}}
                <div class="doc-tabs-bar">
                    <button type="button" class="doc-tab-btn active" id="tabRevisiBtn" onclick="switchPreviewTab('revisi')">
                        Revisi {{ sprintf('%02d', $activeDoc->revisi_ke ?? 1) }} • aktif
                    </button>
                    <button type="button" class="doc-tab-btn inactive" id="tabAwalBtn" onclick="switchPreviewTab('awal')">
                        Dokumen awal • arsip
                    </button>
                </div>

                {{-- Pratinjau Dokumen (Simulated PDF Card) --}}
                <div class="paper-preview-card" id="paperPreviewRevisi">
                    <div class="paper-header">
                        <div class="paper-company">{{ $penugasan->nama_usaha }}</div>
                        <div class="paper-title">DAFTAR BAHAN PRODUK</div>
                        <div class="paper-sub">{{ $firstProduk->nama_produk ?? 'Keripik pisang original' }} • {{ $penugasan->nomor_pengajuan }}</div>
                        <div class="paper-date-badge">
                            Revisi {{ sprintf('%02d', $activeDoc->revisi_ke ?? 1) }} • Diterima LPH pada {{ $activeDoc ? \App\Http\Controllers\AuditorDokumenRevisiController::formatTanggalIndonesia($activeDoc->tanggal_unggah) : '23 November 2026' }}
                        </div>
                    </div>

                    <table class="paper-table">
                        <thead>
                            <tr>
                                <th>Nama bahan</th>
                                <th>Merek / pemasok</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Pisang kepok</td>
                                <td>Tani Makmur</td>
                                <td>Bahan utama</td>
                            </tr>
                            <tr>
                                <td>Minyak goreng</td>
                                <td>Nusantara</td>
                                <td>Tercantum</td>
                            </tr>
                            <tr class="highlighted">
                                <td>Perisa pisang</td>
                                <td>Rasa Alami</td>
                                <td style="color: #B45309; font-weight: 600;">Diperbarui</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="paper-footer">
                        <span>PDF • Pratinjau dokumen</span>
                        <span>Halaman 1 dari 1</span>
                    </div>
                </div>

                {{-- Pratinjau Dokumen Awal (Simulated Arsip) --}}
                <div class="paper-preview-card" id="paperPreviewAwal" style="display: none; background: #FFFDF8;">
                    <div class="paper-header">
                        <div class="paper-company">{{ $penugasan->nama_usaha }}</div>
                        <div class="paper-title">DAFTAR BAHAN PRODUK (DOKUMEN AWAL)</div>
                        <div class="paper-sub">{{ $firstProduk->nama_produk ?? 'Keripik pisang original' }} • {{ $penugasan->nomor_pengajuan }}</div>
                        <div class="paper-date-badge" style="color: #6A7C70;">
                            Dokumen awal • Tersimpan sebagai arsip pengajuan
                        </div>
                    </div>

                    <table class="paper-table">
                        <thead>
                            <tr>
                                <th>Nama bahan</th>
                                <th>Merek / pemasok</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Pisang kepok</td>
                                <td>Tani Makmur</td>
                                <td>Bahan utama</td>
                            </tr>
                            <tr>
                                <td>Minyak goreng</td>
                                <td>Nusantara</td>
                                <td>Tercantum</td>
                            </tr>
                            <tr>
                                <td>Perisa pisang</td>
                                <td>Cap Bintang</td>
                                <td style="color: #DC2626;">Perlu perbaikan</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="paper-footer">
                        <span>PDF • Dokumen awal arsip</span>
                        <span>Halaman 1 dari 1</span>
                    </div>
                </div>

                {{-- Note Bawah --}}
                <div style="font-size: 11px; color: #6A7C70; line-height: 1.5; margin-top: 14px;">
                    Dokumen revisi menggantikan versi sebelumnya untuk pemeriksaan ulang. Dokumen awal tetap tersimpan.
                </div>
            </div>
        </div>

    </div>

    {{-- ========================================================================= --}}
    {{-- MODAL UNGGAH DOKUMEN REVISI (Frame 18.1, 18.4, 18.5) --}}
    {{-- ========================================================================= --}}
    <div id="modalUnggah" class="modal-overlay-custom {{ (session('validation_error') || session('upload_failed') || $errors->any()) ? 'active' : '' }}">
        <div class="modal-dialog-white">
            <div class="modal-tag-amber">DOKUMEN REVISI</div>
            <h2 class="modal-h2-title">Unggah Dokumen Revisi</h2>
            <p class="modal-sub-p">Unggah dokumen revisi yang diterima LPH untuk pengajuan ini.</p>

            {{-- Identitas Pengajuan Readonly --}}
            <div class="modal-readonly-box">
                {{ $penugasan->nomor_pengajuan }} • {{ $penugasan->nama_usaha }}
            </div>

            {{-- Kondisi Validasi Gagal (Frame 18.4) --}}
            <div id="modalClientValidationBanner" class="banner-modal-warn" style="display: {{ (session('validation_error') || $errors->has('file_dokumen')) ? 'block' : 'none' }};">
                <div class="banner-modal-warn-title">Format berkas tidak didukung</div>
                <div class="banner-modal-warn-desc" id="validationErrorText">
                    {{ session('validation_message') ?? $errors->first('file_dokumen') ?? 'Pilih berkas PDF, JPG, atau PNG dengan ukuran maksimal 5 MB.' }}
                </div>
            </div>

            {{-- Kondisi Gagal Diunggah / Error Server (Frame 18.5) --}}
            @if(session('upload_failed') || session('db_error'))
                <div class="banner-modal-danger">
                    <div class="banner-modal-danger-title">Dokumen revisi gagal diunggah</div>
                    <div class="banner-modal-danger-desc">
                        {{ session('db_error') ?? 'Koneksi terputus. Berkas dan keterangan tetap tersedia untuk dicoba lagi.' }}
                    </div>
                </div>
            @endif

            <form id="formUnggahRevisi" method="POST" action="{{ route('auditor.revisi.store', $penugasan->id_penugasan) }}" enctype="multipart/form-data">
                @csrf

                {{-- Pilih Catatan Terkait --}}
                <div class="form-group-modal">
                    <label class="form-label-modal">Pilih catatan terkait (opsional)</label>
                    <select name="id_catatan" class="form-select-modal">
                        <option value="">-- Seluruh Catatan Perbaikan --</option>
                        @foreach($catatanList as $cat)
                            <option value="{{ $cat->id_catatan }}" {{ old('id_catatan') == $cat->id_catatan ? 'selected' : '' }}>
                                {{ $cat->kategori_temuan }} - {{ \Illuminate\Support\Str::limit($cat->instruksi_perbaikan, 45) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Nama Dokumen Revisi --}}
                <div class="form-group-modal">
                    <label class="form-label-modal">Nama dokumen revisi</label>
                    <input type="text"
                           name="nama_dokumen"
                           id="inputNamaDokumen"
                           value="{{ old('nama_dokumen') }}"
                           class="form-input-modal"
                           placeholder="mis. Daftar bahan • Revisi 01">
                </div>

                {{-- Berkas Dokumen Revisi * (Frame 18.1, 18.4) --}}
                <div class="form-group-modal">
                    <label class="form-label-modal">Berkas dokumen revisi *</label>

                    {{-- Hidden file input --}}
                    <input type="file"
                           name="file_dokumen"
                           id="fileDokumenInput"
                           style="display: none;"
                           accept=".pdf,.jpg,.jpeg,.png"
                           onchange="handleFileSelection(this)">

                    <div class="file-picker-card" id="filePickerCard">
                        <div class="file-picker-meta">
                            <span class="file-picker-name" id="filePickerName">
                                {{ old('file_dokumen_name', 'Belum ada berkas dipilih') }}
                            </span>
                            <span class="file-picker-sub" id="filePickerSub">
                                {{ old('file_dokumen_sub', 'Format: PDF, JPG, PNG • Maksimal 5 MB') }}
                            </span>
                        </div>
                        <button type="button" class="btn-choose-file" onclick="document.getElementById('fileDokumenInput').click()">
                            Pilih Berkas
                        </button>
                    </div>
                    <span style="font-size: 11px; color: #6A7C70; margin-top: 4px;">
                        Format: PDF, JPG, PNG • Maksimal 5 MB per berkas
                    </span>
                </div>

                {{-- Keterangan Revisi * --}}
                <div class="form-group-modal">
                    <label class="form-label-modal">Keterangan revisi *</label>
                    <textarea name="keterangan_revisi"
                              id="inputKeteranganRevisi"
                              class="form-textarea-modal"
                              rows="3"
                              required
                              placeholder="Catatan sanitasi tanggal 22-24 November 2026 telah dilengkapi paraf petugas dan bukti pembersihan alat.">{{ old('keterangan_revisi') }}</textarea>
                </div>

                <div style="font-size: 11px; color: #6A7C70; margin-top: 4px;">
                    Dokumen akan dicatat atas nama {{ $user->nama }} sebagai Auditor.
                </div>

                {{-- Action Buttons --}}
                <div class="modal-actions-row">
                    <button type="button" class="btn-modal-cancel" onclick="closeModalUnggah()">
                        Batal
                    </button>
                    <button type="submit" class="btn-modal-submit" id="btnSubmitUnggah">
                        {{ session('upload_failed') ? 'Coba Unggah Lagi' : 'Simpan' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- MODAL PRATINJAU DOKUMEN REVISI (Frame 18.2) --}}
    {{-- ========================================================================= --}}
    <div id="modalPratinjau" class="modal-overlay-custom">
        <div class="modal-dialog-white" style="max-width: 640px;">
            <div style="margin-bottom: 16px;">
                <h2 class="modal-h2-title" style="font-size: 19px; margin-bottom: 4px;">Pratinjau Dokumen Revisi</h2>
                <div style="font-size: 12px; color: #6A7C70;" id="modalPreviewSubtitle">
                    daftar_bahan_revisi_01.pdf • PDF • 245 KB
                </div>
            </div>

            {{-- Dokumen Lembar Pratinjau --}}
            <div class="paper-preview-card" style="margin-bottom: 16px;">
                <div class="paper-header">
                    <div class="paper-company">{{ $penugasan->nama_usaha }}</div>
                    <div class="paper-title" id="modalPreviewDocTitle">DAFTAR BAHAN PRODUK</div>
                    <div class="paper-sub">{{ $firstProduk->nama_produk ?? 'Keripik pisang original' }} • {{ $penugasan->nomor_pengajuan }}</div>
                    <div class="paper-date-badge" id="modalPreviewDateBadge">
                        Revisi 01 • Diterima LPH pada 23 November 2026
                    </div>
                </div>

                <table class="paper-table">
                    <thead>
                        <tr>
                            <th>Nama bahan</th>
                            <th>Merek / pemasok</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Pisang kepok</td>
                            <td>Tani Makmur</td>
                            <td>Bahan utama</td>
                        </tr>
                        <tr>
                            <td>Minyak goreng</td>
                            <td>Nusantara</td>
                            <td>Tercantum</td>
                        </tr>
                        <tr class="highlighted">
                            <td>Perisa pisang</td>
                            <td>Rasa Alami</td>
                            <td style="color: #B45309; font-weight: 600;">Diperbarui</td>
                        </tr>
                    </tbody>
                </table>

                <div style="font-size: 11px; color: #6A7C70; line-height: 1.5; margin-top: 10px;">
                    <div>Diunggah oleh <span id="modalPreviewUploader">{{ $user->nama }}</span> • Auditor LPH UINSA</div>
                    <div style="margin-top: 2px;">Dokumen ini merupakan revisi dari dokumen awal dan menjadi acuan pemeriksaan ulang. Dokumen awal tetap tersimpan dalam riwayat.</div>
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 18px;">
                <span style="font-size: 11px; color: #6A7C70;">Halaman 1 dari 1 • Hanya-baca</span>
                <button type="button" class="btn-modal-cancel" onclick="closeModalPratinjau()">
                    Tutup Pratinjau
                </button>
            </div>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- MODAL BERHASIL DIUNGGAH (Frame 18.3) --}}
    {{-- ========================================================================= --}}
    @if(session('upload_success'))
        <div id="modalBerhasil" class="modal-overlay-custom active">
            <div class="modal-dialog-white">
                <div class="modal-tag-amber">DOKUMEN REVISI</div>
                <h2 class="modal-h2-title">Dokumen Revisi Berhasil Diunggah</h2>

                {{-- Success Banner Box (Frame 18.3) --}}
                <div style="background-color: #ECFDF5; border: 1px solid #D1FAE5; border-radius: 8px; padding: 14px 18px; margin: 16px 0;">
                    <div style="font-size: 13px; font-weight: 700; color: #047857; margin-bottom: 2px;">
                        Dokumen revisi tersimpan
                    </div>
                    <div style="font-size: 12px; color: #065F46;">
                        Dokumen siap digunakan untuk pemeriksaan ulang.
                    </div>
                </div>

                {{-- Detail Berkas Tersimpan --}}
                <div style="padding: 10px 0 16px 0; border-bottom: 1px solid #EAEFEA; margin-bottom: 20px;">
                    <div style="font-size: 14px; font-weight: 700; color: #203B2E; margin-bottom: 4px;">
                        {{ session('uploaded_info.nama_file') ?? 'catatan_sanitasi_revisi_02.pdf' }}
                    </div>
                    <div style="font-size: 12px; color: #6A7C70;">
                        PDF • {{ session('uploaded_info.ukuran') ?? '1,2 MB' }} • {{ session('uploaded_info.auditor') ?? $user->nama }} • {{ session('uploaded_info.waktu') ?? date('d F Y, H.i') . ' WIB' }}
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div style="display: flex; justify-content: flex-end; gap: 10px; flex-wrap: wrap;">
                    <button type="button" class="btn-modal-cancel" onclick="closeModalBerhasil()">
                        Kembali ke Dokumen Revisi
                    </button>
                    <a href="{{ route('auditor.ulang.show', $penugasan->id_penugasan) }}" class="btn-modal-submit" style="text-decoration: none; display: inline-flex; align-items: center;">
                        Lanjut ke Pemeriksaan Ulang
                    </a>
                </div>
            </div>
        </div>
    @endif

@endsection

@section('extra-js')
<script>
    // Tab Pratinjau Kanan (Revisi vs Arsip)
    function switchPreviewTab(type) {
        var tabRevisiBtn = document.getElementById('tabRevisiBtn');
        var tabAwalBtn = document.getElementById('tabAwalBtn');
        var paperRevisi = document.getElementById('paperPreviewRevisi');
        var paperAwal = document.getElementById('paperPreviewAwal');

        if (type === 'revisi') {
            tabRevisiBtn.className = 'doc-tab-btn active';
            tabAwalBtn.className = 'doc-tab-btn inactive';
            paperRevisi.style.display = 'block';
            paperAwal.style.display = 'none';
        } else {
            tabRevisiBtn.className = 'doc-tab-btn inactive';
            tabAwalBtn.className = 'doc-tab-btn active';
            paperRevisi.style.display = 'none';
            paperAwal.style.display = 'block';
        }
    }

    // Modal Unggah Dokumen Revisi
    function openModalUnggah() {
        document.getElementById('modalUnggah').classList.add('active');
    }

    function closeModalUnggah() {
        document.getElementById('modalUnggah').classList.remove('active');
    }

    // Validasi dan Seleksi Berkas Client-side (Frame 18.1, 18.4)
    function handleFileSelection(input) {
        var filePickerName = document.getElementById('filePickerName');
        var filePickerSub = document.getElementById('filePickerSub');
        var filePickerCard = document.getElementById('filePickerCard');
        var warnBanner = document.getElementById('modalClientValidationBanner');
        var warnText = document.getElementById('validationErrorText');
        var submitBtn = document.getElementById('btnSubmitUnggah');
        var namaDokumenInput = document.getElementById('inputNamaDokumen');

        if (!input.files || input.files.length === 0) {
            filePickerName.textContent = 'Belum ada berkas dipilih';
            filePickerSub.textContent = 'Format: PDF, JPG, PNG • Maksimal 5 MB';
            filePickerCard.classList.remove('has-error');
            warnBanner.style.display = 'none';
            submitBtn.disabled = false;
            return;
        }

        var file = input.files[0];
        var fileName = file.name;
        var fileSizeMb = (file.size / (1024 * 1024)).toFixed(1);
        var ext = fileName.split('.').pop().toLowerCase();
        var allowedExts = ['pdf', 'jpg', 'jpeg', 'png'];

        // Default: isi nama dokumen jika masih kosong
        if (namaDokumenInput && !namaDokumenInput.value) {
            var nameWithoutExt = fileName.substring(0, fileName.lastIndexOf('.')) || fileName;
            namaDokumenInput.value = nameWithoutExt.replace(/_/g, ' ');
        }

        // Cek ekstensi
        if (!allowedExts.includes(ext)) {
            filePickerCard.classList.add('has-error');
            filePickerName.textContent = fileName;
            filePickerSub.textContent = ext.toUpperCase() + ' • ' + fileSizeMb + ' MB • Format tidak didukung';
            warnText.textContent = 'Pilih berkas PDF, JPG, atau PNG dengan ukuran maksimal 5 MB.';
            warnBanner.style.display = 'block';
            submitBtn.disabled = true;
            return;
        }

        // Cek ukuran (maks 5MB)
        if (file.size > 5 * 1024 * 1024) {
            filePickerCard.classList.add('has-error');
            filePickerName.textContent = fileName;
            filePickerSub.textContent = ext.toUpperCase() + ' • ' + fileSizeMb + ' MB • Ukuran melebihi 5 MB';
            warnText.textContent = 'Ukuran berkas melebihi batas maksimal 5 MB. Pilih berkas yang lebih kecil.';
            warnBanner.style.display = 'block';
            submitBtn.disabled = true;
            return;
        }

        // Berkas valid
        filePickerCard.classList.remove('has-error');
        filePickerName.textContent = fileName;
        filePickerSub.textContent = ext.toUpperCase() + ' • ' + fileSizeMb + ' MB • Berkas siap diunggah';
        warnBanner.style.display = 'none';
        submitBtn.disabled = false;
    }

    // Modal Pratinjau Dokumen Revisi (Frame 18.2)
    function openModalPratinjau(fileName, fileSize, docTitle, docDate, uploader) {
        document.getElementById('modalPreviewSubtitle').textContent = fileName + ' • PDF • ' + fileSize;
        document.getElementById('modalPreviewDocTitle').textContent = (docTitle || 'DAFTAR BAHAN PRODUK').toUpperCase();
        document.getElementById('modalPreviewDateBadge').textContent = 'Revisi 01 • Diterima LPH pada ' + docDate;
        document.getElementById('modalPreviewUploader').textContent = uploader;
        document.getElementById('modalPratinjau').classList.add('active');
    }

    function closeModalPratinjau() {
        document.getElementById('modalPratinjau').classList.remove('active');
    }

    // Modal Berhasil Diunggah (Frame 18.3)
    function closeModalBerhasil() {
        var modal = document.getElementById('modalBerhasil');
        if (modal) {
            modal.classList.remove('active');
        }
    }

    // Menutup modal jika klik di latar belakang
    window.addEventListener('click', function(e) {
        var modalUnggah = document.getElementById('modalUnggah');
        var modalPratinjau = document.getElementById('modalPratinjau');
        var modalBerhasil = document.getElementById('modalBerhasil');

        if (e.target === modalUnggah) {
            closeModalUnggah();
        }
        if (e.target === modalPratinjau) {
            closeModalPratinjau();
        }
        if (e.target === modalBerhasil) {
            closeModalBerhasil();
        }
    });
</script>
@endsection
