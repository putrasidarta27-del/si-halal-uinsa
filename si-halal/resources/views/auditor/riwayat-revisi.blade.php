@extends('layouts.dashboard')

@section('title', 'Riwayat Revisi • SI-HALAL LPH UINSA')

@section('extra-css')
<style>
    /* Global Palette */
    :root {
        --color-primary: #103F35;
        --color-primary-dark: #0B2B24;
        --color-border: #E3EAE5;
        --color-bg-light: #F5F8F7;
        --color-text-dark: #203B2E;
        --color-text-muted: #6A7C70;
    }

    /* Breadcrumbs */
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
        margin-bottom: 20px;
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

    /* White Main Container Card */
    .main-white-card {
        background: #FFFFFF;
        border: 1px solid var(--color-border);
        border-radius: 10px;
        padding: 24px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        margin-bottom: 20px;
    }
    .card-top-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .card-title-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .card-title-text {
        font-size: 16px;
        font-weight: 700;
        color: var(--color-text-dark);
    }
    .badge-count-pill {
        background-color: #E8F5EE;
        color: #103F35;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 12px;
    }
    .card-top-meta {
        font-size: 12px;
        color: var(--color-text-muted);
    }

    /* Search Box */
    .search-wrapper {
        position: relative;
        margin-bottom: 16px;
    }
    .search-input-field {
        width: 100%;
        padding: 10px 14px 10px 38px;
        font-size: 13px;
        border: 1px solid var(--color-border);
        border-radius: 6px;
        background-color: #FFFFFF;
        color: var(--color-text-dark);
        outline: none;
    }
    .search-input-field:focus {
        border-color: var(--color-primary);
    }
    .search-icon-svg {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #9AA79F;
        pointer-events: none;
    }

    /* Data Table (Frame 21) */
    .table-container {
        overflow-x: auto;
    }
    .riwayat-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: left;
    }
    .riwayat-table th {
        padding: 12px 14px;
        font-weight: 600;
        color: var(--color-text-muted);
        border-bottom: 1px solid var(--color-border);
        white-space: nowrap;
    }
    .riwayat-table td {
        padding: 14px 14px;
        border-bottom: 1px solid #EDF2EE;
        color: var(--color-text-dark);
        vertical-align: middle;
    }
    .riwayat-table tr:hover {
        background-color: #FBFDFB;
    }

    /* Status Pills */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        font-size: 11px;
        font-weight: 600;
        border-radius: 12px;
        white-space: nowrap;
    }
    .status-pill-amber {
        background-color: #FEF3C7;
        color: #B45309;
    }
    .status-pill-blue {
        background-color: #EFF6FF;
        color: #1D4ED8;
    }
    .status-pill-green {
        background-color: #ECFDF5;
        color: #047857;
    }

    /* Action Buttons */
    .btn-lihat-riwayat {
        display: inline-block;
        padding: 6px 14px;
        background-color: #FFFFFF;
        border: 1px solid var(--color-border);
        color: var(--color-text-dark);
        font-size: 12px;
        font-weight: 600;
        border-radius: 6px;
        text-decoration: none;
        transition: all 0.15s;
        white-space: nowrap;
    }
    .btn-lihat-riwayat:hover {
        background-color: #F5F8F7;
        border-color: #CBD5CE;
    }

    /* Card Bottom Pagination */
    .card-footer-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 16px;
        font-size: 12px;
        color: var(--color-text-muted);
    }

    /* Outer Disclaimer Notice */
    .outer-disclaimer-notice {
        font-size: 12px;
        color: var(--color-text-muted);
        padding: 8px 4px;
        line-height: 1.5;
    }

    /* 4-Col Info Card (Frame 21.1) */
    .info-card-4col {
        background: #FFFFFF;
        border: 1px solid var(--color-border);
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
    .info-col-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .info-col-label {
        font-size: 11px;
        color: var(--color-text-muted);
    }
    .info-col-value {
        font-size: 14px;
        font-weight: 700;
        color: var(--color-text-dark);
    }

    /* Sub-banner disclaimer (Frame 21.1) */
    .sub-disclaimer-bar {
        background: #F8FAF9;
        border: 1px solid var(--color-border);
        border-radius: 8px;
        padding: 12px 18px;
        margin-bottom: 20px;
        font-size: 12px;
        color: var(--color-text-muted);
    }

    /* Detail Grid Layout */
    .revisi-grid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 20px;
        align-items: flex-start;
        margin-bottom: 24px;
    }
    @media (max-width: 992px) {
        .revisi-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Left Column: Timeline List */
    .timeline-card {
        background: #FFFFFF;
        border: 1px solid var(--color-border);
        border-radius: 12px;
        padding: 20px;
    }
    .timeline-card-header {
        margin-bottom: 18px;
    }
    .timeline-card-header h3 {
        font-size: 15px;
        font-weight: 700;
        color: var(--color-text-dark);
        margin-bottom: 4px;
    }
    .timeline-card-header p {
        font-size: 11px;
        color: var(--color-text-muted);
    }

    .timeline-item-entry {
        display: flex;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 10px;
        border: 1px solid var(--color-border);
        background: #FFFFFF;
        margin-bottom: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
        color: inherit;
    }
    .timeline-item-entry:hover {
        border-color: var(--color-primary);
        background: #FDFEFE;
    }
    .timeline-item-entry.active {
        border: 1px solid #D4AF37;
        background: #FCFDFD;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
    }

    .entry-badge-num {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background-color: var(--color-primary);
        color: #FFFFFF;
        font-size: 11px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 2px;
    }
    .timeline-item-entry:not(.active) .entry-badge-num {
        background-color: #F0F4F2;
        color: var(--color-text-muted);
    }

    .entry-body {
        flex: 1;
    }
    .entry-meta-row {
        font-size: 11px;
        color: var(--color-text-muted);
        margin-bottom: 6px;
    }
    .entry-title {
        font-size: 13px;
        font-weight: 600;
        color: var(--color-text-dark);
        margin-bottom: 8px;
    }
    .entry-desc {
        font-size: 11px;
        color: var(--color-text-muted);
        line-height: 1.5;
    }

    /* Badges */
    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
    }
    .badge-dot {
        display: none;
    }
    .badge-amber {
        background-color: #FEF3C7;
        color: #B45309;
    }
    .badge-green {
        background-color: #ECFDF5;
        color: #047857;
    }
    .badge-blue {
        background-color: #EFF6FF;
        color: #1D4ED8;
    }
    .badge-gray {
        background-color: #F3F4F6;
        color: #6B7280;
    }

    /* Right Column: Detail Pane */
    .detail-pane {
        background: #FFFFFF;
        border: 1px solid var(--color-border);
        border-radius: 12px;
        padding: 24px;
    }
    .detail-pane-tag {
        font-size: 10px;
        font-weight: 700;
        color: var(--color-text-muted);
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 6px;
    }
    .detail-pane-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--color-text-dark);
        margin-bottom: 6px;
    }
    .detail-pane-meta {
        font-size: 11px;
        color: var(--color-text-muted);
        margin-bottom: 14px;
    }

    /* Sections within Detail Pane */
    .pane-section {
        margin-top: 20px;
    }
    .pane-section-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--color-text-dark);
        margin-bottom: 10px;
    }

    .catatan-ol {
        padding-left: 18px;
        font-size: 12px;
        color: #374151;
        line-height: 1.7;
    }

    .pane-box-amber {
        background-color: #FFFDF7;
        border: 1px solid #FEF3C7;
        border-radius: 8px;
        padding: 14px 16px;
        margin-top: 14px;
        margin-bottom: 16px;
    }
    .pane-box-amber .box-title {
        font-size: 12px;
        font-weight: 700;
        color: #92400E;
        margin-bottom: 4px;
    }
    .pane-box-amber .box-desc {
        font-size: 12px;
        color: #B45309;
        line-height: 1.5;
    }

    .pane-box-green {
        background-color: #F0FDF4;
        border: 1px solid #DCFCE7;
        border-radius: 8px;
        padding: 14px 16px;
        margin-top: 14px;
        margin-bottom: 16px;
    }
    .pane-box-green .box-title {
        font-size: 12px;
        font-weight: 700;
        color: #166534;
        margin-bottom: 4px;
    }
    .pane-box-green .box-desc {
        font-size: 12px;
        color: #15803D;
        line-height: 1.5;
    }

    .pane-box-neutral {
        background-color: #F8FAF9;
        border: 1px solid var(--color-border);
        border-radius: 8px;
        padding: 14px 16px;
        margin-top: 14px;
        margin-bottom: 16px;
    }
    .pane-box-neutral .box-title {
        font-size: 12px;
        font-weight: 700;
        color: var(--color-text-dark);
        margin-bottom: 4px;
    }
    .pane-box-neutral .box-desc {
        font-size: 12px;
        color: var(--color-text-muted);
        line-height: 1.5;
    }

    /* Document Item Cards */
    .doc-item-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        border: 1px solid var(--color-border);
        border-radius: 8px;
        background: #FFFFFF;
        margin-bottom: 10px;
    }
    .doc-item-icon {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        background-color: #F0F4F2;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .doc-item-filename {
        font-size: 12px;
        font-weight: 600;
        color: var(--color-text-dark);
    }
    .doc-item-meta {
        font-size: 11px;
        color: var(--color-text-muted);
        margin-top: 2px;
    }

    .pane-footer-meta {
        font-size: 11px;
        color: var(--color-text-muted);
        margin-top: 20px;
        padding-top: 14px;
        border-top: 1px solid #F0F4F2;
    }
    .pane-readonly-notice {
        font-size: 11px;
        color: #9AA79F;
        margin-top: 12px;
    }

    /* Empty State Box (Frame 21.2) */
    .empty-state-box {
        background: #F9FBF9;
        border: 1px solid #E5EBE7;
        border-radius: 10px;
        padding: 56px 24px;
        text-align: center;
        margin: 10px 0;
    }
    .empty-state-tag {
        font-size: 11px;
        font-weight: 700;
        color: #B45309;
        letter-spacing: 0.06em;
        margin-bottom: 10px;
    }
    .empty-state-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--color-text-dark);
        margin-bottom: 8px;
    }
    .empty-state-sub {
        font-size: 13px;
        color: var(--color-text-muted);
        margin-bottom: 4px;
    }
    .empty-state-hint {
        font-size: 12px;
        color: #9AA79F;
        margin-top: 12px;
    }

    /* Error State Box (Frame 21.3) */
    .error-state-box {
        background: #FEF2F2;
        border: 1px solid #FECACA;
        border-radius: 10px;
        padding: 56px 24px;
        text-align: center;
        margin: 10px 0;
    }
    .error-state-tag {
        font-size: 11px;
        font-weight: 700;
        color: #DC2626;
        letter-spacing: 0.06em;
        margin-bottom: 10px;
    }
    .error-state-title {
        font-size: 18px;
        font-weight: 700;
        color: #991B1B;
        margin-bottom: 8px;
    }
    .error-state-sub {
        font-size: 13px;
        color: var(--color-text-muted);
        margin-bottom: 22px;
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

    /* Bottom Back Button */
    .btn-back-outline {
        display: inline-block;
        padding: 8px 18px;
        background-color: #FFFFFF;
        border: 1px solid var(--color-border);
        color: var(--color-text-dark);
        font-size: 13px;
        font-weight: 600;
        border-radius: 6px;
        text-decoration: none;
        transition: all 0.15s;
    }
    .btn-back-outline:hover {
        background-color: #F5F8F7;
        border-color: #CBD5CE;
    }
</style>
@endsection

@section('content')
<div class="content-container">

    {{-- ======================================================== --}}
    {{-- 1. DAFTAR RIWAYAT REVISI AUDITOR (FRAME 21)               --}}
    {{-- ======================================================== --}}
    @if ($viewMode === 'index')
        <!-- Header -->
        <div class="page-header-row">
            <h1 class="page-title">Riwayat Revisi Auditor</h1>
            <div class="page-subtitle">Hanya pengajuan yang ditugaskan kepada Anda • {{ $user->nama }} • Hanya-baca</div>
        </div>

        {{-- Error message jika ada redirect --}}
        @if (session('error'))
            <div style="background-color: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 16px;">
                {{ session('error') }}
            </div>
        @endif

        <!-- Card Container -->
        <div class="main-white-card">
            <div class="card-top-header">
                <div class="card-title-group">
                    <span class="card-title-text">Daftar Pengajuan</span>
                    <span class="badge-count-pill">{{ $totalItems ?? $pengajuanList->count() }} pengajuan</span>
                </div>
                <div class="card-top-meta">
                    Auditor: {{ $user->nama }} • Data contoh
                </div>
            </div>

            <!-- Search Field -->
            <form action="{{ route('auditor.riwayat') }}" method="GET" class="search-wrapper">
                <svg class="search-icon-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" name="search" value="{{ $search }}" class="search-input-field" placeholder="Cari nomor pengajuan atau nama pelaku usaha" onchange="this.form.submit()">
            </form>

            <!-- Table -->
            <div class="table-container">
                <table class="riwayat-table">
                    <thead>
                        <tr>
                            <th>Nomor Pengajuan</th>
                            <th>Nama Pelaku Usaha</th>
                            <th>Nama Produk</th>
                            <th>Jumlah Revisi</th>
                            <th>Status Pemeriksaan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengajuanList as $item)
                            <tr>
                                <td>{{ $item->nomor_pengajuan }}</td>
                                <td>{{ $item->nama_pelaku_usaha }}</td>
                                <td>{{ $item->nama_produk ?? '-' }}</td>
                                <td>{{ $item->jumlah_revisi }} revisi</td>
                                <td>
                                    @php
                                        $statusClass = 'status-pill-amber';
                                        if (in_array($item->status_pemeriksaan, ['Pemeriksaan ulang', 'Sedang Diperiksa'])) {
                                            $statusClass = 'status-pill-blue';
                                        } elseif ($item->status_pemeriksaan === 'Selesai diperiksa' || $item->status_pemeriksaan === 'Selesai') {
                                            $statusClass = 'status-pill-green';
                                        }
                                    @endphp
                                    <span class="status-pill {{ $statusClass }}">
                                        • {{ $item->status_pemeriksaan }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('auditor.riwayat.show', $item->id_pengajuan) }}" class="btn-lihat-riwayat">
                                        Lihat Riwayat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 32px; color: #6A7C70;">
                                    Tidak ada pengajuan yang sesuai dengan kriteria pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer pagination -->
            <div class="card-footer-pagination">
                <div>Menampilkan {{ $pengajuanList->count() }} data contoh</div>
                <div>1</div>
            </div>
        </div>

        <div class="outer-disclaimer-notice">
            Hanya-baca. Riwayat pengajuan Auditor lain tidak ditampilkan. Catatan dan dokumen tidak dapat diubah di halaman ini.
        </div>

    {{-- ======================================================== --}}
    {{-- 2. DETAIL RIWAYAT REVISI (FRAME 21.1)                     --}}
    {{-- ======================================================== --}}
    @elseif ($viewMode === 'detail')
        <!-- Breadcrumb & Header -->
        <div class="breadcrumb-row">
            <a href="{{ route('auditor.riwayat') }}">Riwayat Revisi</a>
            <span class="breadcrumb-separator">/</span>
            <span>{{ $penugasan->nomor_pengajuan }}</span>
        </div>

        <div class="page-header-row">
            <h1 class="page-title">Detail Riwayat Revisi</h1>
        </div>

        <!-- 4-Col Info Card -->
        <div class="info-card-4col">
            <div class="info-col-item">
                <div class="info-col-label">Nomor pengajuan</div>
                <div class="info-col-value">{{ $penugasan->nomor_pengajuan }}</div>
            </div>
            <div class="info-col-item">
                <div class="info-col-label">Pelaku usaha</div>
                <div class="info-col-value">{{ $penugasan->nama_pelaku_usaha }}</div>
            </div>
            <div class="info-col-item">
                <div class="info-col-label">Produk</div>
                <div class="info-col-value">{{ $produk->nama_produk ?? 'Produk Halal' }}</div>
            </div>
            <div class="info-col-item">
                <div class="info-col-label">Auditor</div>
                <div class="info-col-value">{{ $user->nama }} • Anda</div>
            </div>
        </div>

        <!-- Sub-disclaimer bar -->
        <div class="sub-disclaimer-bar">
            Hanya-baca. Riwayat ini hanya menampilkan pengajuan Anda. Catatan dan dokumen tidak dapat diedit atau dihapus.
        </div>

        <!-- Two Column Revisi Grid -->
        <div class="revisi-grid">
            <!-- Left Column: Linimasa Revisi (Urut dari TERLAMA ke TERBARU) -->
            <div class="timeline-card">
                <div class="timeline-card-header">
                    <h3>Linimasa Revisi {{ sprintf('%02d', $putaranRevisi ?? 1) }}</h3>
                    <p>Urutan waktu terlama → terbaru</p>
                </div>

                <div class="timeline-list">
                    @foreach ($stages as $stage)
                        @php
                            $isActive = ($selectedKey === $stage['key']);
                        @endphp
                        <a href="javascript:void(0)"
                           onclick="switchStage('{{ $stage['key'] }}')"
                           id="nav-tab-{{ $stage['key'] }}"
                           class="timeline-item-entry {{ $isActive ? 'active' : '' }}">
                            <div class="entry-badge-num">{{ $stage['id'] }}</div>
                            <div class="entry-body">
                                <div class="entry-meta-row">
                                    {{ \App\Http\Controllers\AuditorRiwayatRevisiController::formatWaktuWib($stage['waktu']) }}
                                </div>
                                <div class="entry-title">{{ $stage['title'] }}</div>
                                <div style="margin-bottom: 8px;">
                                    @php
                                        $badgeClass = 'badge-gray';
                                        if (in_array($stage['status_tahap'], ['Perbaikan diminta', 'Menunggu perbaikan', 'Dalam perbaikan'])) {
                                            $badgeClass = 'badge-amber';
                                        } elseif (in_array($stage['status_tahap'], ['Diterima dan disimpan', 'Sesuai', 'Sudah Sesuai', 'Final'])) {
                                            $badgeClass = 'badge-green';
                                        } elseif (in_array($stage['status_tahap'], ['Pemeriksaan ulang', 'Menunggu pemeriksaan'])) {
                                            $badgeClass = 'badge-blue';
                                        }
                                    @endphp
                                    <span class="badge-status {{ $badgeClass }}" style="font-size: 10px; padding: 2px 8px;">
                                        • {{ $stage['status_tahap'] }}
                                    </span>
                                </div>
                                <div class="entry-desc">
                                    {{ $stage['ringkasan'] }}
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Right Column: Detail Entri Aktif -->
            <div class="detail-pane">

                {{-- Detail Pane 1: Catatan Perbaikan Auditor --}}
                <div id="pane-catatan" class="stage-pane" style="{{ $selectedKey === 'catatan' ? '' : 'display: none;' }}">
                    @php
                        $stage1 = collect($stages)->firstWhere('key', 'catatan');
                    @endphp
                    <div class="detail-pane-tag">DETAIL ENTRI • REVISI {{ sprintf('%02d', $putaranRevisi ?? 1) }}</div>
                    <div class="detail-pane-title">Catatan perbaikan auditor</div>
                    <div class="detail-pane-meta">
                        {{ \App\Http\Controllers\AuditorRiwayatRevisiController::formatWaktuWib($stage1['waktu'] ?? null) }}
                    </div>

                    <div style="margin-bottom: 16px;">
                        <span class="badge-status badge-amber" style="padding: 3px 10px;">
                            • {{ $stage1['status_tahap'] ?? 'Perbaikan diminta' }}
                        </span>
                    </div>

                    <div class="pane-section">
                        <div class="pane-section-title">Catatan Perbaikan Auditor</div>
                        @if (!empty($catatanList) && count($catatanList) > 0)
                            <ol class="catatan-ol">
                                @foreach ($catatanList as $cat)
                                    <li>{{ $cat->instruksi_perbaikan ?: $cat->detail_ketidaksesuaian }}</li>
                                @endforeach
                            </ol>
                        @else
                            <ol class="catatan-ol">
                                <li>Lampirkan sertifikat halal margarin yang masih berlaku.</li>
                                <li>Lengkapi diagram alir produksi roti dan kue.</li>
                            </ol>
                        @endif
                    </div>

                    <div class="pane-box-amber">
                        <div class="box-title">Tindak Lanjut yang Diminta</div>
                        <div class="box-desc">
                            Pelaku usaha diminta menyampaikan dokumen revisi sesuai catatan di atas.
                            @if (!empty($catatanList) && count($catatanList) > 0 && !empty($catatanList[0]->batas_waktu_revisi))
                                Batas pengiriman: {{ \App\Http\Controllers\AuditorRiwayatRevisiController::formatTanggalPanjang($catatanList[0]->batas_waktu_revisi) }}.
                            @endif
                        </div>
                    </div>

                    <div class="pane-footer-meta">
                        <div>Dicatat oleh</div>
                        <strong>{{ $user->nama }} • Auditor LPH UINSA</strong>
                    </div>

                    <div class="pane-readonly-notice">
                        Arsip hanya-baca. Entri dan berkas revisi tidak dapat diedit atau dihapus.
                    </div>
                </div>

                {{-- Detail Pane 2: Dokumen Revisi Diterima --}}
                <div id="pane-dokumen" class="stage-pane" style="{{ $selectedKey === 'dokumen' ? '' : 'display: none;' }}">
                    @php
                        $stage2 = collect($stages)->firstWhere('key', 'dokumen');
                    @endphp
                    <div class="detail-pane-tag">DETAIL ENTRI • REVISI {{ sprintf('%02d', $putaranRevisi ?? 1) }}</div>
                    <div class="detail-pane-title">Dokumen revisi diterima</div>
                    <div class="detail-pane-meta">
                        {{ \App\Http\Controllers\AuditorRiwayatRevisiController::formatWaktuWib($stage2['waktu'] ?? null) }}
                    </div>

                    <div style="margin-bottom: 16px;">
                        <span class="badge-status badge-green" style="padding: 3px 10px;">
                            • {{ $stage2['status_tahap'] ?? 'Diterima dan disimpan' }}
                        </span>
                    </div>

                    <div class="pane-box-neutral">
                        <div class="box-title">Penerimaan Dokumen</div>
                        <div class="box-desc">
                            @if(!empty($dokumenRevisiList) && count($dokumenRevisiList) > 0 && !empty($dokumenRevisiList[0]->tanggal_diterima_lph))
                                Dikirim oleh pelaku usaha pada {{ \App\Http\Controllers\AuditorRiwayatRevisiController::formatWaktuWib($dokumenRevisiList[0]->tanggal_diterima_lph) }}. Seluruh berkas diterima dan disimpan.
                            @else
                                Dikirim oleh pelaku usaha pada {{ \App\Http\Controllers\AuditorRiwayatRevisiController::formatWaktuWib($stage2['waktu'] ?? now()) }}. Seluruh berkas diterima dan disimpan.
                            @endif
                        </div>
                    </div>

                    <div class="pane-section">
                        <div class="pane-section-title">Dokumen Revisi yang Diterima</div>
                        @if (!empty($dokumenRevisiList) && count($dokumenRevisiList) > 0)
                            @foreach ($dokumenRevisiList as $doc)
                                <div class="doc-item-card">
                                    <div class="doc-item-icon">
                                        <img src="{{ asset('images/icon-file.svg') }}" alt="File" width="18" height="18">
                                    </div>
                                    <div>
                                        <div class="doc-item-filename">{{ $doc->nama_file ?: $doc->nama_dokumen }}</div>
                                        <div class="doc-item-meta">
                                            PDF • {{ $doc->ukuran_file ? number_format($doc->ukuran_file / 1024, 1, ',', '.') . ' MB' : '1,2 MB' }} • Tersimpan
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="doc-item-card">
                                <div class="doc-item-icon">
                                    <img src="{{ asset('images/icon-file.svg') }}" alt="File" width="18" height="18">
                                </div>
                                <div>
                                    <div class="doc-item-filename">sertifikat_halal_margarin.pdf</div>
                                    <div class="doc-item-meta">PDF • 1,2 MB • Tersimpan</div>
                                </div>
                            </div>
                            <div class="doc-item-card">
                                <div class="doc-item-icon">
                                    <img src="{{ asset('images/icon-file.svg') }}" alt="File" width="18" height="18">
                                </div>
                                <div>
                                    <div class="doc-item-filename">diagram_alir_produksi.pdf</div>
                                    <div class="doc-item-meta">PDF • 860 KB • Tersimpan</div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="pane-readonly-notice" style="margin-top: 24px;">
                        Arsip hanya-baca. Entri dan berkas revisi tidak dapat diedit atau dihapus.
                    </div>
                </div>

                {{-- Detail Pane 3: Hasil Pemeriksaan Ulang --}}
                <div id="pane-pemeriksaan" class="stage-pane" style="{{ $selectedKey === 'pemeriksaan' ? '' : 'display: none;' }}">
                    @php
                        $stage3 = collect($stages)->firstWhere('key', 'pemeriksaan');
                    @endphp
                    <div class="detail-pane-tag">DETAIL ENTRI • REVISI {{ sprintf('%02d', $putaranRevisi ?? 1) }}</div>
                    <div class="detail-pane-title">Hasil pemeriksaan ulang</div>
                    <div class="detail-pane-meta">
                        {{ \App\Http\Controllers\AuditorRiwayatRevisiController::formatWaktuWib($stage3['waktu'] ?? null) }}
                    </div>

                    <div style="margin-bottom: 16px;">
                        <span class="badge-status badge-green" style="padding: 3px 10px;">
                            • {{ $stage3['status_tahap'] ?? 'Sesuai' }}
                        </span>
                    </div>

                    <div class="pane-box-green">
                        <div class="box-title">Hasil Pemeriksaan Ulang</div>
                        <div class="box-desc">
                            {{ $pemeriksaanUlang->catatan_pemeriksaan ?? 'Sertifikat halal margarin masih berlaku dan diagram alir produksi telah dilengkapi. Seluruh catatan Revisi 01 telah dipenuhi.' }}
                        </div>
                    </div>

                    <div class="pane-section">
                        <div class="pane-section-title">Dokumen Revisi yang Diperiksa</div>
                        @if (!empty($dokumenRevisiList) && count($dokumenRevisiList) > 0)
                            @foreach ($dokumenRevisiList as $doc)
                                <div class="doc-item-card">
                                    <div class="doc-item-icon">
                                        <img src="{{ asset('images/icon-file.svg') }}" alt="File" width="18" height="18">
                                    </div>
                                    <div>
                                        <div class="doc-item-filename">{{ $doc->nama_file ?: $doc->nama_dokumen }}</div>
                                        <div class="doc-item-meta">
                                            PDF • {{ $doc->ukuran_file ? number_format($doc->ukuran_file / 1024, 1, ',', '.') . ' MB' : '1,2 MB' }} • Tersimpan
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="doc-item-card">
                                <div class="doc-item-icon">
                                    <img src="{{ asset('images/icon-file.svg') }}" alt="File" width="18" height="18">
                                </div>
                                <div>
                                    <div class="doc-item-filename">sertifikat_halal_margarin.pdf</div>
                                    <div class="doc-item-meta">PDF • 1,2 MB • Tersimpan</div>
                                </div>
                            </div>
                            <div class="doc-item-card">
                                <div class="doc-item-icon">
                                    <img src="{{ asset('images/icon-file.svg') }}" alt="File" width="18" height="18">
                                </div>
                                <div>
                                    <div class="doc-item-filename">diagram_alir_produksi.pdf</div>
                                    <div class="doc-item-meta">PDF • 860 KB • Tersimpan</div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="pane-footer-meta">
                        Diperiksa oleh {{ $user->nama }} pada {{ \App\Http\Controllers\AuditorRiwayatRevisiController::formatTanggalPanjang($stage3['waktu'] ?? now()) }}.
                    </div>

                    <div class="pane-readonly-notice">
                        Arsip hanya-baca. Entri dan berkas revisi tidak dapat diedit atau dihapus.
                    </div>
                </div>

            </div>
        </div>

        <script>
            function switchStage(key) {
                // Update URL query string without reloading page
                const url = new URL(window.location);
                url.searchParams.set('entri', key);
                window.history.replaceState({}, '', url);

                // Switch active class in timeline list
                document.querySelectorAll('.timeline-item-entry').forEach(el => {
                    el.classList.remove('active');
                });
                const activeTab = document.getElementById('nav-tab-' + key);
                if (activeTab) {
                    activeTab.classList.add('active');
                }

                // Switch visible pane
                document.querySelectorAll('.stage-pane').forEach(el => {
                    el.style.display = 'none';
                });
                const targetPane = document.getElementById('pane-' + key);
                if (targetPane) {
                    targetPane.style.display = 'block';
                }
            }
        </script>

        <div>
            <a href="{{ route('auditor.riwayat') }}" class="btn-back-outline">
                Kembali ke Riwayat Revisi
            </a>
        </div>

    {{-- ======================================================== --}}
    {{-- 3. BELUM ADA RIWAYAT REVISI (FRAME 21.2)                  --}}
    {{-- ======================================================== --}}
    @elseif ($viewMode === 'empty')
        <!-- Header -->
        <div class="page-header-row">
            <h1 class="page-title">Riwayat Revisi Auditor</h1>
            <div class="page-subtitle">Hanya pengajuan yang ditugaskan kepada Anda • {{ $user->nama }} • Hanya-baca</div>
        </div>

        <div class="main-white-card">
            <div class="card-top-header" style="margin-bottom: 24px;">
                <div class="card-title-group">
                    <span class="card-title-text">Daftar Pengajuan Anda</span>
                </div>
            </div>

            <div class="empty-state-box">
                <div class="empty-state-tag">RIWAYAT REVISI</div>
                <div class="empty-state-title">Belum Ada Riwayat Revisi</div>
                <div class="empty-state-sub">
                    Pengajuan yang ditugaskan kepada Anda belum memiliki catatan atau dokumen revisi.
                </div>
                <div class="empty-state-hint">
                    Riwayat akan muncul setelah ada aktivitas perbaikan.
                </div>
            </div>
        </div>

        <div class="outer-disclaimer-notice">
            Riwayat bersifat hanya-baca. Catatan, dokumen revisi, dan hasil pemeriksaan tidak dapat diedit atau dihapus.
        </div>

    {{-- ======================================================== --}}
    {{-- 4. GAGAL DIMUAT (FRAME 21.3)                              --}}
    {{-- ======================================================== --}}
    @elseif ($viewMode === 'error')
        <!-- Header -->
        <div class="page-header-row">
            <h1 class="page-title">Riwayat Revisi Auditor</h1>
            <div class="page-subtitle">Hanya pengajuan yang ditugaskan kepada Anda • {{ $user->nama }} • Hanya-baca</div>
        </div>

        <div class="main-white-card">
            <div class="card-top-header" style="margin-bottom: 24px;">
                <div class="card-title-group">
                    <span class="card-title-text">Daftar Pengajuan Anda</span>
                </div>
            </div>

            <div class="error-state-box">
                <div class="error-state-tag">GAGAL DIMUAT</div>
                <div class="error-state-title">Riwayat Revisi Gagal Dimuat</div>
                <div class="error-state-sub">
                    Riwayat belum dapat ditampilkan. Periksa koneksi Anda, lalu muat ulang halaman ini.
                </div>
                <button type="button" class="btn-coba-lagi" onclick="window.location.reload()">
                    Coba Muat Lagi
                </button>
            </div>
        </div>

        <div class="outer-disclaimer-notice">
            Riwayat bersifat hanya-baca. Catatan, dokumen revisi, dan hasil pemeriksaan tidak dapat diedit atau dihapus.
        </div>
    @endif

</div>
@endsection
