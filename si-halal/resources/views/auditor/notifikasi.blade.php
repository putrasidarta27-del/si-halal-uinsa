@extends('layouts.dashboard')

@section('title', 'Notifikasi • SI-HALAL LPH UINSA')

@section('extra-css')
<style>
    /* Global Variables */
    :root {
        --color-primary: #103F35;
        --color-primary-dark: #0B2B24;
        --color-border: #E3EAE5;
        --color-bg-light: #F5F8F7;
        --color-text-dark: #203B2E;
        --color-text-muted: #6A7C70;
    }

    /* Breadcrumb */
    .breadcrumb-row {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        color: var(--color-text-muted);
        margin-bottom: 8px;
    }
    .breadcrumb-row a {
        color: var(--color-text-dark);
        text-decoration: none;
        font-weight: 500;
    }
    .breadcrumb-row a:hover {
        color: var(--color-primary);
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
        margin-bottom: 20px;
        gap: 16px;
        flex-wrap: wrap;
    }
    .page-title {
        font-size: 24px;
        font-weight: 700;
        color: var(--color-text-dark);
        margin: 0;
        letter-spacing: -0.02em;
    }
    .page-subtitle {
        font-size: 12px;
        color: var(--color-text-muted);
        margin-top: 4px;
    }
    .header-sample-date {
        font-size: 12px;
        color: var(--color-text-muted);
    }

    /* Top Stats Grid (Frame 22) */
    .stats-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .stats-grid-2 {
            grid-template-columns: 1fr;
        }
    }
    .stat-card-notif {
        background: #FFFFFF;
        border: 1px solid var(--color-border);
        border-radius: 10px;
        padding: 18px 22px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    .stat-notif-title {
        font-size: 12px;
        color: var(--color-text-muted);
        margin-bottom: 8px;
    }
    .stat-notif-body {
        display: flex;
        align-items: baseline;
        gap: 14px;
    }
    .stat-notif-num {
        font-size: 30px;
        font-weight: 700;
        color: var(--color-text-dark);
        line-height: 1;
    }
    .stat-notif-num-amber {
        color: #B45309;
    }
    .stat-notif-sub {
        font-size: 12px;
        color: var(--color-text-muted);
    }

    /* Main Card */
    .notif-card-container {
        background: #FFFFFF;
        border: 1px solid var(--color-border);
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        overflow: hidden;
        margin-bottom: 20px;
    }
    .notif-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 22px;
        border-bottom: 1px solid #EDF2EE;
    }
    .notif-card-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--color-text-dark);
    }
    .notif-card-meta {
        font-size: 12px;
        color: var(--color-text-muted);
    }

    /* Filter Bar */
    .notif-filter-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 22px;
        border-bottom: 1px solid #EDF2EE;
        background-color: #FAFCFA;
        flex-wrap: wrap;
        gap: 12px;
    }
    .notif-filter-left {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .filter-select {
        padding: 7px 12px;
        font-size: 12px;
        border: 1px solid var(--color-border);
        border-radius: 6px;
        background-color: #FFFFFF;
        color: var(--color-text-dark);
        outline: none;
        cursor: pointer;
    }
    .filter-select:focus {
        border-color: var(--color-primary);
    }
    .notif-filter-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .notif-total-badge {
        font-size: 12px;
        color: var(--color-text-muted);
    }
    .btn-baca-semua {
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 600;
        background-color: #FFFFFF;
        border: 1px solid var(--color-border);
        color: var(--color-text-dark);
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .btn-baca-semua:hover {
        background-color: #F5F8F7;
        border-color: #CBD5CE;
    }

    /* Notification List Rows (Frame 22) */
    .notif-item-link {
        display: grid;
        grid-template-columns: 44px 1fr 180px 140px 120px;
        align-items: center;
        padding: 16px 22px;
        border-bottom: 1px solid #EDF2EE;
        text-decoration: none;
        color: inherit;
        gap: 16px;
        transition: background-color 0.15s;
    }
    @media (max-width: 900px) {
        .notif-item-link {
            grid-template-columns: 44px 1fr 120px;
        }
        .notif-cat-col, .notif-time-col {
            display: none;
        }
    }
    .notif-item-link:hover {
        background-color: #F8FAF9;
    }
    .notif-item-link.unread {
        background-color: #FFFDF5;
    }
    .notif-item-link.unread:hover {
        background-color: #FEF9EB;
    }
    .notif-icon-box {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background-color: #F3F6F4;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #103F35;
    }
    .notif-item-link.unread .notif-icon-box {
        background-color: #FEF3C7;
        color: #B45309;
    }
    .notif-title-row {
        font-size: 13px;
        font-weight: 700;
        color: var(--color-text-dark);
        margin-bottom: 3px;
    }
    .notif-desc-row {
        font-size: 12px;
        color: var(--color-text-muted);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .notif-cat-col {
        font-size: 12px;
        color: var(--color-text-dark);
        font-weight: 500;
    }
    .notif-time-col {
        font-size: 12px;
        color: var(--color-text-dark);
        text-align: right;
    }
    .notif-time-sub {
        font-size: 11px;
        color: var(--color-text-muted);
        margin-top: 2px;
    }

    /* Badges */
    .badge-notif-amber {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        background-color: #FEF3C7;
        color: #B45309;
        font-size: 11px;
        font-weight: 600;
        border-radius: 12px;
        white-space: nowrap;
    }
    .badge-notif-gray {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        background-color: #F3F4F6;
        color: #4B5563;
        font-size: 11px;
        font-weight: 500;
        border-radius: 12px;
        white-space: nowrap;
    }

    /* Bottom Pagination */
    .notif-footer-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 22px;
        font-size: 12px;
        color: var(--color-text-muted);
        background-color: #FFFFFF;
    }

    /* Outer Disclaimer Notice */
    .outer-notice-bar {
        font-size: 12px;
        color: var(--color-text-muted);
        padding: 8px 4px;
        line-height: 1.5;
    }

    /* Empty State Box (Frame 22.2) */
    .empty-notif-box {
        padding: 60px 24px;
        text-align: center;
    }
    .empty-notif-tag {
        font-size: 11px;
        font-weight: 700;
        color: #B45309;
        letter-spacing: 0.06em;
        margin-bottom: 10px;
    }
    .empty-notif-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--color-text-dark);
        margin-bottom: 8px;
    }
    .empty-notif-desc {
        font-size: 13px;
        color: var(--color-text-muted);
        max-width: 480px;
        margin: 0 auto 16px auto;
        line-height: 1.5;
    }
    .empty-notif-hint {
        font-size: 12px;
        color: #9AA79F;
    }

    /* Error State Box (Frame 22.3) */
    .error-notif-box {
        background-color: #FEF2F2;
        border: 1px solid #FECACA;
        border-radius: 10px;
        padding: 56px 24px;
        text-align: center;
        margin: 20px 22px;
    }
    .error-notif-tag {
        font-size: 11px;
        font-weight: 700;
        color: #DC2626;
        letter-spacing: 0.06em;
        margin-bottom: 10px;
    }
    .error-notif-title {
        font-size: 18px;
        font-weight: 700;
        color: #991B1B;
        margin-bottom: 8px;
    }
    .error-notif-desc {
        font-size: 13px;
        color: var(--color-text-muted);
        max-width: 460px;
        margin: 0 auto 22px auto;
        line-height: 1.5;
    }
    .btn-coba-lagi {
        padding: 10px 24px;
        background-color: var(--color-primary);
        color: #FFFFFF;
        font-size: 13px;
        font-weight: 600;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.15s;
    }
    .btn-coba-lagi:hover {
        background-color: var(--color-primary-dark);
    }

    /* Detail Notifikasi (Frame 22.1) */
    .detail-notif-card {
        background: #FFFFFF;
        border: 1px solid var(--color-border);
        border-radius: 10px;
        padding: 28px 32px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        margin-bottom: 24px;
    }
    .detail-notif-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .detail-notif-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--color-text-dark);
        margin-bottom: 10px;
    }
    .detail-notif-desc {
        font-size: 14px;
        color: #4B5563;
        line-height: 1.6;
        margin-bottom: 24px;
    }
    .detail-notif-inner-box {
        background: #F8FAF9;
        border: 1px solid #E5EBE7;
        border-radius: 8px;
        padding: 20px 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 18px;
    }
    @media (max-width: 600px) {
        .detail-notif-inner-box {
            grid-template-columns: 1fr;
        }
    }
    .detail-info-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .detail-info-label {
        font-size: 11px;
        color: var(--color-text-muted);
    }
    .detail-info-value {
        font-size: 13px;
        font-weight: 700;
        color: var(--color-text-dark);
    }
    .detail-status-line {
        font-size: 12px;
        color: var(--color-text-muted);
        margin-bottom: 4px;
    }
    .detail-read-line {
        font-size: 11px;
        color: #9AA79F;
    }

    /* Detail Bottom Actions */
    .detail-action-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }
    .btn-notif-outline {
        padding: 9px 20px;
        background-color: #FFFFFF;
        border: 1px solid var(--color-border);
        color: var(--color-text-dark);
        font-size: 13px;
        font-weight: 600;
        border-radius: 6px;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.15s;
    }
    .btn-notif-outline:hover {
        background-color: #F5F8F7;
        border-color: #CBD5CE;
    }
    .btn-notif-primary {
        padding: 9px 24px;
        background-color: var(--color-primary);
        border: 1px solid var(--color-primary);
        color: #FFFFFF;
        font-size: 13px;
        font-weight: 600;
        border-radius: 6px;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.15s;
    }
    .btn-notif-primary:hover {
        background-color: var(--color-primary-dark);
        border-color: var(--color-primary-dark);
        color: #FFFFFF;
    }
</style>
@endsection

@section('content')
<div class="content-container">

    {{-- ======================================================== --}}
    {{-- 1. DAFTAR NOTIFIKASI AUDITOR (FRAME 22)                   --}}
    {{-- ======================================================== --}}
    @if ($viewMode === 'index')
        <!-- Header -->
        <div class="page-header-row">
            <div>
                <h1 class="page-title">Notifikasi</h1>
                <div class="page-subtitle">Penugasan, dokumen revisi, dan perubahan status untuk {{ $user->nama }} • Auditor</div>
            </div>
            <div class="header-sample-date">
                Data contoh • {{ \App\Http\Controllers\AuditorNotifikasiController::formatTanggalSingkat(date('Y-m-d')) }}
            </div>
        </div>

        {{-- Success Banner from Action --}}
        @if (session('success'))
            <div style="background-color: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 12px 18px; border-radius: 8px; font-size: 13px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Top 2 Summary Cards (Frame 22) --}}
        <div class="stats-grid-2">
            <div class="stat-card-notif">
                <div class="stat-notif-title">Total notifikasi</div>
                <div class="stat-notif-body">
                    <div class="stat-notif-num">{{ $totalNotifikasi }}</div>
                    <div class="stat-notif-sub">Pembaruan untuk pengajuan Anda</div>
                </div>
            </div>
            <div class="stat-card-notif">
                <div class="stat-notif-title">Belum dibaca</div>
                <div class="stat-notif-body">
                    <div class="stat-notif-num stat-notif-num-amber">{{ $unreadCount }}</div>
                    <div class="stat-notif-sub">Perlu Anda tinjau</div>
                </div>
            </div>
        </div>

        {{-- Main Notification Card Container --}}
        <div class="notif-card-container">
            <div class="notif-card-header">
                <div class="notif-card-title">Semua notifikasi</div>
                <div class="notif-card-meta">Terbaru ditampilkan lebih dahulu</div>
            </div>

            {{-- Filter Bar --}}
            <div class="notif-filter-bar">
                <form action="{{ route('auditor.notifikasi') }}" method="GET" class="notif-filter-left">
                    <select name="kategori" class="filter-select" onchange="this.form.submit()">
                        <option value="">Kategori: Semua kategori</option>
                        @foreach ($validKategori as $kat)
                            <option value="{{ $kat }}" {{ $kategoriFilter === $kat ? 'selected' : '' }}>
                                {{ \App\Http\Controllers\AuditorNotifikasiController::getKategoriLabel($kat) }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status" class="filter-select" onchange="this.form.submit()">
                        <option value="">Status: Semua status</option>
                        <option value="Belum dibaca" {{ $statusFilter === 'Belum dibaca' ? 'selected' : '' }}>Belum dibaca</option>
                        <option value="Sudah dibaca" {{ $statusFilter === 'Sudah dibaca' ? 'selected' : '' }}>Sudah dibaca</option>
                    </select>
                </form>

                <div class="notif-filter-right">
                    <div class="notif-total-badge">{{ $filteredCount }} notifikasi</div>

                    @if ($unreadCount > 0)
                        <form action="{{ route('auditor.notifikasi.baca-semua') }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="btn-baca-semua">Tandai semua dibaca</button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Notification List Rows --}}
            <div>
                @forelse ($notifikasiList as $item)
                    @php
                        $isUnread = ($item->sudah_dibaca == 0);
                        $kategoriLabel = \App\Http\Controllers\AuditorNotifikasiController::getKategoriLabel($item->kategori);
                    @endphp
                    <a href="{{ route('auditor.notifikasi.show', $item->id_notifikasi) }}" class="notif-item-link {{ $isUnread ? 'unread' : '' }}">
                        <!-- Icon Column -->
                        <div class="notif-icon-box">
                            @if ($item->kategori === 'Penugasan Auditor')
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                            @elseif ($item->kategori === 'Dokumen Revisi Diterima')
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                </svg>
                            @elseif ($item->kategori === 'Perubahan Status Pemeriksaan')
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="23 4 23 10 17 10"></polyline>
                                    <polyline points="1 20 1 14 7 14"></polyline>
                                    <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
                                </svg>
                            @else
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 20h9"></path>
                                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                </svg>
                            @endif
                        </div>

                        <!-- Content Column -->
                        <div>
                            <div class="notif-title-row">{{ $item->judul }}</div>
                            <div class="notif-desc-row">
                                @if ($item->nomor_pengajuan)
                                    <strong>{{ $item->nomor_pengajuan }}</strong>
                                    @if ($item->nama_usaha) • {{ $item->nama_usaha }} @endif
                                @else
                                    {{ $item->isi }}
                                @endif
                            </div>
                        </div>

                        <!-- Category Column -->
                        <div class="notif-cat-col">
                            {{ $kategoriLabel }}
                        </div>

                        <!-- Date & Time Column -->
                        <div class="notif-time-col">
                            <div>{{ \App\Http\Controllers\AuditorNotifikasiController::formatTanggalSingkat($item->waktu_dibuat) }}</div>
                            <div class="notif-time-sub">{{ \App\Http\Controllers\AuditorNotifikasiController::formatJamWib($item->waktu_dibuat) }}</div>
                        </div>

                        <!-- Badge Column -->
                        <div style="text-align: right;">
                            @if ($isUnread)
                                <span class="badge-notif-amber">• Belum dibaca</span>
                            @else
                                <span class="badge-notif-gray">✓ Sudah dibaca</span>
                            @endif
                        </div>
                    </a>
                @empty
                    <div style="text-align: center; padding: 48px 20px; color: #6A7C70; font-size: 13px;">
                        Tidak ada notifikasi yang sesuai filter.
                    </div>
                @endforelse
            </div>

            {{-- Footer Pagination --}}
            <div class="notif-footer-pagination">
                <div>Menampilkan {{ $notifikasiList->count() }} data contoh</div>
                <div>Halaman 1 dari 1</div>
            </div>
        </div>

        <div class="outer-notice-bar">
            Notifikasi dikirim otomatis oleh sistem. Membuka notifikasi akan menandainya sebagai sudah dibaca.
        </div>

    {{-- ======================================================== --}}
    {{-- 2. DETAIL NOTIFIKASI (FRAME 22.1)                         --}}
    {{-- ======================================================== --}}
    @elseif ($viewMode === 'detail')
        @php
            $kategoriLabel = \App\Http\Controllers\AuditorNotifikasiController::getKategoriLabel($notifikasi->kategori);
        @endphp

        <!-- Breadcrumb & Header -->
        <div class="breadcrumb-row">
            <a href="{{ route('auditor.notifikasi') }}">Notifikasi</a>
            <span class="breadcrumb-separator">/</span>
            <span>{{ $kategoriLabel }}</span>
        </div>

        <div class="page-header-row">
            <h1 class="page-title">Detail Notifikasi</h1>
        </div>

        <!-- Detail Notification Card -->
        <div class="detail-notif-card">
            <div class="detail-notif-top">
                <span class="badge-notif-amber">{{ $kategoriLabel }}</span>
                <span style="font-size: 12px; color: var(--color-text-muted);">
                    {{ \App\Http\Controllers\AuditorNotifikasiController::formatWaktuLengkap($notifikasi->waktu_dibuat) }}
                </span>
            </div>

            <div class="detail-notif-title">{{ $notifikasi->judul }}</div>
            <div class="detail-notif-desc">{{ $notifikasi->isi }}</div>

            <!-- Inner Pengajuan Box -->
            <div class="detail-notif-inner-box">
                <div class="detail-info-group">
                    <div class="detail-info-label">Nomor pengajuan</div>
                    <div class="detail-info-value">{{ $notifikasi->nomor_pengajuan ?? '-' }}</div>
                </div>
                <div class="detail-info-group">
                    <div class="detail-info-label">Pelaku usaha</div>
                    <div class="detail-info-value">{{ $notifikasi->nama_usaha ?? '-' }}</div>
                </div>
                <div class="detail-info-group">
                    <div class="detail-info-label">Produk</div>
                    <div class="detail-info-value">{{ $notifikasi->nama_produk ?? 'Produk Halal' }}</div>
                </div>
                <div class="detail-info-group">
                    <div class="detail-info-label">Auditor penerima</div>
                    <div class="detail-info-value">{{ $user->nama }} • Anda</div>
                </div>
            </div>

            <div class="detail-status-line">
                Status pengajuan: <strong>{{ $notifikasi->status_pengajuan ?? 'Ditugaskan' }}</strong>
            </div>
            <div class="detail-read-line">
                Notifikasi ini sudah dibaca.
            </div>
        </div>

        <!-- Bottom Actions -->
        <div class="detail-action-bar">
            <div>
                <a href="{{ route('auditor.notifikasi') }}" class="btn-notif-outline">Kembali ke Notifikasi</a>
            </div>
            <div>
                @if ($penugasan)
                    <a href="{{ route('auditor.penugasan.show', $penugasan->id_penugasan) }}" class="btn-notif-primary">Lihat Pengajuan</a>
                @else
                    <a href="{{ route('auditor.penugasan') }}" class="btn-notif-primary">Lihat Pengajuan</a>
                @endif
            </div>
        </div>

    {{-- ======================================================== --}}
    {{-- 3. BELUM ADA NOTIFIKASI (FRAME 22.2)                      --}}
    {{-- ======================================================== --}}
    @elseif ($viewMode === 'empty')
        <!-- Header -->
        <div class="page-header-row">
            <div>
                <h1 class="page-title">Notifikasi</h1>
                <div class="page-subtitle">Penugasan, dokumen revisi, dan perubahan status untuk {{ $user->nama }} • Auditor</div>
            </div>
            <div class="header-sample-date">
                Data contoh • {{ \App\Http\Controllers\AuditorNotifikasiController::formatTanggalSingkat(date('Y-m-d')) }}
            </div>
        </div>

        <!-- Top 2 Summary Cards -->
        <div class="stats-grid-2">
            <div class="stat-card-notif">
                <div class="stat-notif-title">Total notifikasi</div>
                <div class="stat-notif-body">
                    <div class="stat-notif-num">0</div>
                    <div class="stat-notif-sub">Seluruh pembaruan pengajuan</div>
                </div>
            </div>
            <div class="stat-card-notif">
                <div class="stat-notif-title">Belum dibaca</div>
                <div class="stat-notif-body">
                    <div class="stat-notif-num stat-notif-num-amber">0</div>
                    <div class="stat-notif-sub">Perlu Anda tinjau</div>
                </div>
            </div>
        </div>

        <div class="notif-card-container">
            <div class="notif-card-header">
                <div class="notif-card-title">Semua notifikasi</div>
                <div class="notif-card-meta">Terbaru ditampilkan lebih dahulu</div>
            </div>

            <div class="notif-filter-bar">
                <div class="notif-filter-left">
                    <select class="filter-select" disabled>
                        <option>Kategori: Semua kategori</option>
                    </select>
                    <select class="filter-select" disabled>
                        <option>Status: Semua status</option>
                    </select>
                </div>
                <div class="notif-filter-right">
                    <div class="notif-total-badge">0 notifikasi</div>
                </div>
            </div>

            <div class="empty-notif-box">
                <div class="empty-notif-tag">BELUM ADA PEMBARUAN</div>
                <div class="empty-notif-title">Belum Ada Notifikasi</div>
                <div class="empty-notif-desc">
                    Notifikasi penugasan baru, dokumen revisi diterima, dan perubahan status pengajuan Anda akan tampil di sini.
                </div>
                <div class="empty-notif-hint">
                    Anda sudah melihat semua pembaruan.
                </div>
            </div>

            <div class="notif-footer-pagination">
                <div>Menampilkan 0 dari 0 notifikasi</div>
            </div>
        </div>

        <div class="outer-notice-bar">
            Notifikasi dikirim otomatis oleh sistem. Membuka notifikasi akan menandainya sebagai sudah dibaca.
        </div>

    {{-- ======================================================== --}}
    {{-- 4. GAGAL DIMUAT (FRAME 22.3)                              --}}
    {{-- ======================================================== --}}
    @elseif ($viewMode === 'error')
        <!-- Header -->
        <div class="page-header-row">
            <div>
                <h1 class="page-title">Notifikasi</h1>
                <div class="page-subtitle">Penugasan, dokumen revisi, dan perubahan status untuk {{ $user->nama }} • Auditor</div>
            </div>
            <div class="header-sample-date">
                Data contoh • {{ \App\Http\Controllers\AuditorNotifikasiController::formatTanggalSingkat(date('Y-m-d')) }}
            </div>
        </div>

        <!-- Top 2 Summary Cards (Placeholders) -->
        <div class="stats-grid-2">
            <div class="stat-card-notif">
                <div class="stat-notif-title">Total notifikasi</div>
                <div class="stat-notif-body">
                    <div class="stat-notif-num" style="color: #A3B5AA;">—</div>
                    <div class="stat-notif-sub">Seluruh pembaruan pengajuan</div>
                </div>
            </div>
            <div class="stat-card-notif">
                <div class="stat-notif-title">Belum dibaca</div>
                <div class="stat-notif-body">
                    <div class="stat-notif-num" style="color: #A3B5AA;">—</div>
                    <div class="stat-notif-sub">Perlu Anda tinjau</div>
                </div>
            </div>
        </div>

        <div class="notif-card-container">
            <div class="notif-card-header">
                <div class="notif-card-title">Semua notifikasi</div>
                <div class="notif-card-meta">Terbaru ditampilkan lebih dahulu</div>
            </div>

            <div class="notif-filter-bar">
                <div class="notif-filter-left">
                    <select class="filter-select" disabled>
                        <option>Kategori: Semua kategori</option>
                    </select>
                    <select class="filter-select" disabled>
                        <option>Status: Semua status</option>
                    </select>
                </div>
                <div class="notif-filter-right">
                    <div class="notif-total-badge" style="color: #991B1B;">Belum dimuat</div>
                </div>
            </div>

            <div class="error-notif-box">
                <div class="error-notif-tag">GAGAL DIMUAT</div>
                <div class="error-notif-title">Notifikasi Gagal Dimuat</div>
                <div class="error-notif-desc">
                    Pembaruan pengajuan belum dapat ditampilkan. Periksa koneksi Anda, lalu coba muat kembali.
                </div>
                <button type="button" class="btn-coba-lagi" onclick="window.location.reload()">
                    Coba Muat Lagi
                </button>
            </div>

            <div class="notif-footer-pagination">
                <div>Daftar belum tersedia. Silakan coba lagi.</div>
            </div>
        </div>

        <div class="outer-notice-bar">
            Notifikasi dikirim otomatis oleh sistem. Membuka notifikasi akan menandainya sebagai sudah dibaca.
        </div>
    @endif

</div>
@endsection
