@extends('layouts.dashboard')

@section('title', 'Laporan Pemeriksaan • SI-HALAL LPH UINSA')

@section('extra-css')
<style>
    /* Global Typography & Palette */
    :root {
        --color-primary: #103F35;
        --color-primary-dark: #0B2B24;
        --color-primary-light: #EBF3F0;
        --color-gold: #D3AF61;
        --color-border: #E3EAE5;
        --color-bg-light: #F5F8F7;
        --color-text-dark: #203B2E;
        --color-text-muted: #6A7C70;
        --color-success-bg: #ECFDF5;
        --color-success-text: #065F46;
        --color-success-border: #A7F3D0;
        --color-danger-bg: #FEF2F2;
        --color-danger-text: #991B1B;
        --color-danger-border: #FECACA;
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
    .badge-sample-date {
        font-size: 12px;
        color: var(--color-text-muted);
    }

    /* Top Stats Grid (Frame 20) */
    .stats-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 800px) {
        .stats-grid-2 {
            grid-template-columns: 1fr;
        }
    }
    .stat-card-lap {
        background: #FFFFFF;
        border: 1px solid var(--color-border);
        border-radius: 10px;
        padding: 18px 22px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    .stat-card-title {
        font-size: 12px;
        color: var(--color-text-muted);
        margin-bottom: 8px;
    }
    .stat-card-body {
        display: flex;
        align-items: baseline;
        gap: 12px;
    }
    .stat-big-num {
        font-size: 32px;
        font-weight: 700;
        color: var(--color-text-dark);
        line-height: 1;
    }
    .stat-desc {
        display: flex;
        flex-direction: column;
    }
    .stat-desc-main {
        font-size: 13px;
        font-weight: 600;
        color: var(--color-text-dark);
    }
    .stat-desc-sub {
        font-size: 11px;
        color: var(--color-text-muted);
        margin-top: 2px;
    }
    .stat-card-info-text {
        font-size: 12px;
        color: var(--color-text-muted);
        line-height: 1.5;
    }

    /* Table Container (Frame 20) */
    .lap-table-card {
        background: #FFFFFF;
        border: 1px solid var(--color-border);
        border-radius: 10px;
        padding: 20px 24px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        margin-bottom: 24px;
    }
    .lap-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .lap-table-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--color-text-dark);
    }
    .lap-table-meta {
        font-size: 12px;
        color: var(--color-text-muted);
    }
    .lap-filter-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }
    .lap-search-box {
        flex: 1;
        min-width: 280px;
        position: relative;
    }
    .lap-search-box input {
        width: 100%;
        padding: 9px 12px 9px 36px;
        font-size: 13px;
        border: 1px solid var(--color-border);
        border-radius: 6px;
        background-color: #FFFFFF;
        color: var(--color-text-dark);
        outline: none;
    }
    .lap-search-box input:focus {
        border-color: var(--color-primary);
    }
    .lap-search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #9AA79F;
        pointer-events: none;
    }
    .lap-sort-label {
        font-size: 12px;
        color: var(--color-text-muted);
    }

    /* Data Table */
    .table-responsive {
        overflow-x: auto;
    }
    .lap-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: left;
    }
    .lap-table th {
        padding: 12px 14px;
        font-weight: 600;
        color: var(--color-text-muted);
        border-bottom: 1px solid var(--color-border);
        white-space: nowrap;
    }
    .lap-table td {
        padding: 14px 14px;
        border-bottom: 1px solid #EDF2EE;
        color: var(--color-text-dark);
        vertical-align: middle;
    }
    .lap-table tr:hover {
        background-color: #FBFDFB;
    }
    .nomor-lap-text {
        font-weight: 600;
        color: var(--color-text-dark);
    }
    .nomor-lap-empty {
        color: #9AA79F;
        font-style: italic;
    }
    .badge-status-green {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        background-color: #E8F5EE;
        color: #103F35;
        font-size: 11px;
        font-weight: 600;
        border-radius: 12px;
    }
    .badge-status-gold {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        background-color: #FEF3C7;
        color: #92400E;
        font-size: 11px;
        font-weight: 600;
        border-radius: 12px;
    }
    .btn-laporan-action {
        display: inline-block;
        padding: 6px 14px;
        background-color: var(--color-primary);
        color: #FFFFFF;
        font-size: 12px;
        font-weight: 600;
        border-radius: 6px;
        text-decoration: none;
        transition: background-color 0.15s;
        border: none;
        cursor: pointer;
        white-space: nowrap;
    }
    .btn-laporan-action:hover {
        background-color: var(--color-primary-dark);
        color: #FFFFFF;
    }

    /* Pagination row */
    .lap-pagination-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 16px;
        font-size: 12px;
        color: var(--color-text-muted);
    }

    /* 3-Col Top Info Card (Frame 20.4) */
    .info-card-3col {
        background: #FFFFFF;
        border: 1px solid var(--color-border);
        border-radius: 10px;
        padding: 18px 24px;
        margin-bottom: 20px;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    @media (max-width: 800px) {
        .info-card-3col {
            grid-template-columns: 1fr;
            gap: 16px;
        }
    }
    .info-item-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .info-label {
        font-size: 11px;
        color: var(--color-text-muted);
    }
    .info-value-strong {
        font-size: 14px;
        font-weight: 700;
        color: var(--color-text-dark);
    }
    .info-value-sub {
        font-size: 12px;
        color: var(--color-text-muted);
    }

    /* Section Report Cards (Frame 20.4) */
    .report-card {
        background: #FFFFFF;
        border: 1px solid var(--color-border);
        border-radius: 10px;
        padding: 20px 24px;
        margin-bottom: 16px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    .report-card-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--color-text-dark);
        margin-bottom: 8px;
    }
    .report-card-sub {
        font-size: 12px;
        color: var(--color-text-muted);
        margin-bottom: 12px;
    }
    .report-card-body {
        font-size: 13px;
        color: var(--color-text-dark);
        line-height: 1.6;
    }

    /* Report Form Inputs */
    .form-group-report {
        margin-bottom: 12px;
    }
    .form-control-report {
        width: 100%;
        padding: 10px 14px;
        font-size: 13px;
        border: 1px solid var(--color-border);
        border-radius: 6px;
        background: #FFFFFF;
        color: var(--color-text-dark);
        font-family: inherit;
        resize: vertical;
        outline: none;
        line-height: 1.5;
    }
    .form-control-report:focus {
        border-color: var(--color-primary);
        box-shadow: 0 0 0 2px rgba(16, 63, 53, 0.1);
    }
    .form-control-readonly {
        background-color: #F8FAF9;
        cursor: not-allowed;
    }

    /* Temuan item list */
    .temuan-item {
        background-color: #F8FAF9;
        border: 1px solid #E5EBE7;
        border-radius: 6px;
        padding: 12px 16px;
        margin-bottom: 8px;
    }
    .temuan-item-header {
        font-size: 12px;
        font-weight: 700;
        color: var(--color-text-dark);
        margin-bottom: 4px;
    }
    .temuan-item-desc {
        font-size: 12px;
        color: var(--color-text-muted);
        line-height: 1.4;
    }

    /* Kesimpulan Green Box */
    .kesimpulan-box {
        display: flex;
        align-items: center;
        gap: 12px;
        background-color: #EBF7F0;
        border: 1px solid #C4E9D4;
        border-radius: 8px;
        padding: 12px 18px;
        margin-bottom: 12px;
    }
    .kesimpulan-pill {
        background-color: #103F35;
        color: #FFFFFF;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 12px;
    }
    .kesimpulan-text {
        font-size: 13px;
        font-weight: 600;
        color: #103F35;
    }

    /* Action Bar (Bottom) */
    .action-bar-lap {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 24px;
        gap: 16px;
        flex-wrap: wrap;
    }
    .btn-lap-outline {
        padding: 8px 18px;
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
    .btn-lap-outline:hover {
        background-color: #F5F8F7;
        border-color: #CBD5CE;
    }
    .btn-lap-primary {
        padding: 8px 22px;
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
    .btn-lap-primary:hover {
        background-color: var(--color-primary-dark);
        border-color: var(--color-primary-dark);
        color: #FFFFFF;
    }

    /* Success & Error Banners (Frames 20.1, 20.2, 20.5) */
    .banner-alert {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        gap: 16px;
        font-size: 13px;
    }
    .banner-alert-success {
        background-color: var(--color-success-bg);
        border: 1px solid var(--color-success-border);
        color: var(--color-success-text);
    }
    .banner-alert-danger {
        background-color: var(--color-danger-bg);
        border: 1px solid var(--color-danger-border);
        color: var(--color-danger-text);
    }
    .banner-alert-content {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .btn-banner-retry {
        padding: 6px 14px;
        background-color: #FFFFFF;
        border: 1px solid var(--color-danger-border);
        color: var(--color-danger-text);
        font-size: 12px;
        font-weight: 600;
        border-radius: 6px;
        cursor: pointer;
        white-space: nowrap;
    }
    .btn-banner-retry:hover {
        background-color: #FFF5F5;
    }

    /* Modal Confirmation (Frame 20.3) */
    .modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.45);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1050;
        padding: 20px;
    }
    .modal-backdrop.show {
        display: flex;
    }
    .modal-box {
        background: #FFFFFF;
        border-radius: 12px;
        max-width: 440px;
        width: 100%;
        padding: 28px 24px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        text-align: center;
    }
    .modal-icon-circle {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background-color: #E8F5EE;
        color: #103F35;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
    }
    .modal-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--color-text-dark);
        margin-bottom: 10px;
    }
    .modal-body-text {
        font-size: 13px;
        color: var(--color-text-muted);
        line-height: 1.5;
        margin-bottom: 24px;
    }
    .modal-actions {
        display: flex;
        gap: 12px;
        justify-content: center;
    }
    .modal-actions button {
        flex: 1;
        padding: 10px 16px;
        font-size: 13px;
        font-weight: 600;
        border-radius: 6px;
        cursor: pointer;
    }

    /* Print styling */
    @media print {
        aside, .action-bar-lap, .breadcrumb-row, .banner-alert {
            display: none !important;
        }
        body {
            background-color: #FFFFFF !important;
        }
        .report-card, .info-card-3col {
            box-shadow: none !important;
            border: 1px solid #CCC !important;
        }
    }
</style>
@endsection

@section('content')
<div class="content-container">

    {{-- ======================================================== --}}
    {{-- 1. DAFTAR LAPORAN PEMERIKSAAN (INDEX - FRAME 20)           --}}
    {{-- ======================================================== --}}
    @if ($viewMode === 'index')
        <!-- Breadcrumb & Header -->
        <div class="breadcrumb-row">
            <a href="{{ route('auditor.laporan') }}">Laporan Pemeriksaan</a>
            <span class="breadcrumb-separator">/</span>
            <span>Daftar Laporan</span>
        </div>

        <div class="page-header-row">
            <div>
                <h1 class="page-title">Laporan Pemeriksaan</h1>
                <div class="page-subtitle">Lihat hasil pemeriksaan halal yang telah disimpan oleh Auditor.</div>
            </div>
            <div class="badge-sample-date">
                Data contoh • {{ \App\Http\Controllers\AuditorLaporanController::formatTanggalPanjang(date('Y-m-d')) }}
            </div>
        </div>

        {{-- Success Banner from Redirect --}}
        @if (session('success'))
            <div class="banner-alert banner-alert-success">
                <div class="banner-alert-content">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <circle cx="10" cy="10" r="9" stroke="#059669" stroke-width="2"/>
                        <path d="M6 10L9 13L14 7" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        {{-- Top Summary Stats (Frame 20) --}}
        <div class="stats-grid-2">
            <div class="stat-card-lap">
                <div class="stat-card-title">Jumlah laporan selesai</div>
                <div class="stat-card-body">
                    <div class="stat-big-num">{{ $jumlahLaporanSelesai }}</div>
                    <div class="stat-desc">
                        <div class="stat-desc-main">Laporan tersimpan</div>
                        <div class="stat-desc-sub">Hasil pemeriksaan dinyatakan Sesuai</div>
                    </div>
                </div>
            </div>
            <div class="stat-card-lap">
                <div class="stat-card-title">Laporan dari pemeriksaan yang telah selesai</div>
                <div class="stat-card-info-text">
                    Laporan hanya dibuat jika hasil akhir dinyatakan Sesuai. Laporan yang telah disimpan oleh Auditor tersedia untuk dilihat Admin.
                </div>
            </div>
        </div>

        {{-- Table Card (Frame 20) --}}
        <div class="lap-table-card">
            <div class="lap-table-header">
                <div class="lap-table-title">Daftar Laporan Pemeriksaan</div>
                <div class="lap-table-meta">{{ $totalPengajuanSesuai }} pengajuan • Seluruhnya Sesuai</div>
            </div>

            {{-- Filter & Search Toolbar --}}
            <form action="{{ route('auditor.laporan') }}" method="GET" class="lap-filter-row">
                <div class="lap-search-box">
                    <svg class="lap-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nomor pengajuan atau nama pelaku usaha..." onchange="this.form.submit()">
                </div>
                <div class="lap-sort-label">
                    Urutan: Nomor laporan
                </div>
            </form>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="lap-table">
                    <thead>
                        <tr>
                            <th>Nomor Laporan</th>
                            <th>Nomor Pengajuan</th>
                            <th>Nama Pelaku Usaha</th>
                            <th>Produk</th>
                            <th>Tanggal Pemeriksaan</th>
                            <th>Hasil</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td>
                                    @if ($item->id_laporan && $item->nomor_laporan)
                                        <span class="nomor-lap-text">{{ $item->nomor_laporan }}</span>
                                    @else
                                        <span class="nomor-lap-empty">Belum disusun</span>
                                    @endif
                                </td>
                                <td>{{ $item->nomor_pengajuan }}</td>
                                <td>{{ $item->nama_pelaku_usaha }}</td>
                                <td>{{ $item->nama_produk ?? '-' }}</td>
                                <td>
                                    {{ \App\Http\Controllers\AuditorLaporanController::formatTanggalSingkat($item->tanggal_pemeriksaan_terakhir ?? $item->tanggal_penugasan) }}
                                </td>
                                <td>
                                    <span class="badge-status-green">Sesuai</span>
                                </td>
                                <td>
                                    @if ($item->id_laporan)
                                        <a href="{{ route('auditor.laporan.show', $item->id_laporan) }}" class="btn-laporan-action">
                                            Lihat Laporan
                                        </a>
                                    @else
                                        <a href="{{ route('auditor.laporan.create', $item->id_penugasan) }}" class="btn-laporan-action">
                                            Susun Laporan
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 32px; color: #6A7C70;">
                                    Belum ada data laporan pemeriksaan yang selesai atau sesuai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination info --}}
            <div class="lap-pagination-row">
                <div>Menampilkan {{ $items->count() }} data contoh</div>
                <div>Halaman 1 dari 1</div>
            </div>
        </div>

    {{-- ======================================================== --}}
    {{-- 2. FORM SUSUN LAPORAN (FORM - FRAME 20.4 FORM MODE)       --}}
    {{-- ======================================================== --}}
    @elseif ($viewMode === 'form')
        <!-- Breadcrumb & Header -->
        <div class="breadcrumb-row">
            <a href="{{ route('auditor.penugasan') }}">Penugasan Saya</a>
            <span class="breadcrumb-separator">/</span>
            <a href="{{ route('auditor.penugasan.show', $penugasan->id_penugasan) }}">Detail Pengajuan</a>
            <span class="breadcrumb-separator">/</span>
            <span>Laporan Pemeriksaan</span>
        </div>

        <div class="page-header-row">
            <h1 class="page-title">Laporan Pemeriksaan</h1>
            <span class="badge-status-green">Selesai</span>
        </div>

        {{-- Failure / Error Banner (Frame 20.1 / Frame 20.5) --}}
        @if (session('db_error'))
            <div class="banner-alert banner-alert-danger" id="bannerError">
                <div class="banner-alert-content">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M10 2L1 18H19L10 2Z" stroke="#B91C1C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <line x1="10" y1="8" x2="10" y2="12" stroke="#B91C1C" stroke-width="2" stroke-linecap="round"/>
                        <circle cx="10" cy="15" r="1" fill="#B91C1C"/>
                    </svg>
                    <span>{{ session('db_error') }}</span>
                </div>
                <button type="button" class="btn-banner-retry" onclick="submitLaporan()">
                    Coba Simpan Lagi
                </button>
            </div>
        @endif

        {{-- 3-Col Top Info Card --}}
        <div class="info-card-3col">
            <div class="info-item-group">
                <div>
                    <div class="info-label">Nomor pengajuan</div>
                    <div class="info-value-strong">{{ $penugasan->nomor_pengajuan }}</div>
                </div>
                <div style="margin-top: 8px;">
                    <div class="info-label">Pelaku usaha</div>
                    <div class="info-value-strong">{{ $penugasan->nama_pelaku_usaha }}</div>
                </div>
            </div>
            <div class="info-item-group">
                <div class="info-label">Produk</div>
                <div class="info-value-strong">{{ $firstProduk->nama_produk ?? 'Produk Halal' }}</div>
                <div class="info-value-sub">
                    {{ $firstProduk->varian_produk ?? '' }}
                    @if(isset($firstProduk->merek_dagang)) • {{ $firstProduk->merek_dagang }} @endif
                </div>
            </div>
            <div class="info-item-group">
                <div class="info-label">Auditor yang ditugaskan</div>
                <div class="info-value-strong">{{ $user->nama }}</div>
                <div class="info-value-sub">
                    {{ \App\Http\Controllers\AuditorLaporanController::formatTanggalPanjang($tanggalLaporan) }}
                </div>
            </div>
        </div>

        {{-- Form Susun Laporan --}}
        <form id="formLaporan" action="{{ route('auditor.laporan.store', $penugasan->id_penugasan) }}" method="POST">
            @csrf
            <input type="hidden" name="action" id="formAction" value="simpan">
            <input type="hidden" name="tanggal_pemeriksaan" value="{{ old('tanggal_pemeriksaan', $tanggalPemeriksaan) }}">

            {{-- Card 1: Nomor Laporan & Tanggal --}}
            <div class="report-card">
                <div class="report-card-title">Nomor Laporan Pemeriksaan</div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <div class="info-label" style="margin-bottom: 4px;">Nomor Laporan *</div>
                        <input type="text" name="nomor_laporan" id="inputNomorLaporan" class="form-control-report form-control-readonly" value="{{ old('nomor_laporan', $nomorLaporan) }}" readonly>
                    </div>
                    <div>
                        <div class="info-label" style="margin-bottom: 4px;">Tanggal Laporan *</div>
                        <input type="date" name="tanggal_laporan" class="form-control-report" value="{{ old('tanggal_laporan', $tanggalLaporan) }}">
                    </div>
                </div>
            </div>

            {{-- Card 2: Ringkasan Hasil Audit --}}
            <div class="report-card">
                <div class="report-card-title">Ringkasan Hasil Audit</div>
                <div class="report-card-sub">Pemeriksaan dokumen, bahan, dan proses produksi telah selesai.</div>
                <textarea name="ringkasan_hasil" rows="3" class="form-control-report">{{ old('ringkasan_hasil', $defaultRingkasan) }}</textarea>
            </div>

            {{-- Card 3: Temuan & Catatan --}}
            <div class="report-card">
                <div class="report-card-title">Temuan & Catatan</div>
                <div class="report-card-sub">Daftar ketidaksesuaian yang dicatat dan hasil verifikasi perbaikan.</div>
                <textarea name="temuan" rows="4" class="form-control-report">{{ old('temuan', $defaultTemuan) }}</textarea>
            </div>

            {{-- Card 4: Hasil Pemeriksaan Ulang --}}
            <div class="report-card">
                <div class="report-card-title">Hasil Pemeriksaan Ulang</div>
                <div class="report-card-sub">Keterangan pemeriksaan ulang (jika dilakukan).</div>
                <textarea name="hasil_pemeriksaan_ulang" rows="3" class="form-control-report">{{ old('hasil_pemeriksaan_ulang', $defaultPemeriksaanUlang) }}</textarea>
            </div>

            {{-- Card 5: Kesimpulan --}}
            <div class="report-card">
                <div class="report-card-title">Kesimpulan</div>
                <div class="kesimpulan-box">
                    <span class="kesimpulan-pill">Sesuai</span>
                    <span class="kesimpulan-text">Pemeriksaan selesai. Tidak ada catatan perbaikan yang masih terbuka.</span>
                </div>
                <textarea name="kesimpulan" rows="2" class="form-control-report">{{ old('kesimpulan', $defaultKesimpulan) }}</textarea>
            </div>

            {{-- Bottom Actions --}}
            <div class="action-bar-lap">
                <div>
                    <a href="{{ route('auditor.laporan') }}" class="btn-lap-outline">Kembali</a>
                </div>
                <div style="display: flex; gap: 12px;">
                    <button type="button" class="btn-lap-outline" onclick="saveAsDraft()">Simpan Draf</button>
                    <button type="button" class="btn-lap-primary" onclick="openConfirmModal()">Simpan Laporan</button>
                </div>
            </div>
        </form>

    {{-- ======================================================== --}}
    {{-- 3. DETAIL LAPORAN PEMERIKSAAN (SHOW - FRAME 20.4 READ-ONLY)--}}
    {{-- ======================================================== --}}
    @elseif ($viewMode === 'show')
        <!-- Breadcrumb & Header -->
        <div class="breadcrumb-row">
            <a href="{{ route('auditor.penugasan') }}">Penugasan Saya</a>
            <span class="breadcrumb-separator">/</span>
            <a href="{{ route('auditor.penugasan.show', $penugasan->id_penugasan ?? $laporan->id_pengajuan) }}">Detail Pengajuan</a>
            <span class="breadcrumb-separator">/</span>
            <span>Laporan Pemeriksaan</span>
        </div>

        <div class="page-header-row">
            <h1 class="page-title">Laporan Pemeriksaan</h1>
            <span class="badge-status-green">Selesai</span>
        </div>

        {{-- Error Banner --}}
        @if (session('error'))
            <div class="banner-alert" style="background-color: #FEF2F2; border: 1px solid #F87171; color: #991B1B;">
                <div class="banner-alert-content">
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        {{-- Success Saved Banner (Frame 20.2) --}}
        @if (session('success_saved'))
            <div class="banner-alert banner-alert-success">
                <div class="banner-alert-content">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <circle cx="10" cy="10" r="9" stroke="#059669" stroke-width="2"/>
                        <path d="M6 10L9 13L14 7" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>{{ session('success_saved') }}</span>
                </div>
            </div>
        @endif

        {{-- 3-Col Top Info Card --}}
        <div class="info-card-3col">
            <div class="info-item-group">
                <div>
                    <div class="info-label">Nomor pengajuan</div>
                    <div class="info-value-strong">{{ $laporan->nomor_pengajuan }}</div>
                </div>
                <div style="margin-top: 8px;">
                    <div class="info-label">Pelaku usaha</div>
                    <div class="info-value-strong">{{ $laporan->nama_pelaku_usaha }}</div>
                </div>
            </div>
            <div class="info-item-group">
                <div class="info-label">Produk</div>
                <div class="info-value-strong">{{ $firstProduk->nama_produk ?? 'Produk Halal' }}</div>
                <div class="info-value-sub">
                    {{ $firstProduk->varian_produk ?? '' }}
                    @if(isset($firstProduk->merek_dagang)) • {{ $firstProduk->merek_dagang }} @endif
                </div>
            </div>
            <div class="info-item-group">
                <div class="info-label">Auditor yang ditugaskan</div>
                <div class="info-value-strong">{{ $laporan->nama_auditor ?? $user->nama }}</div>
                <div class="info-value-sub">
                    {{ \App\Http\Controllers\AuditorLaporanController::formatTanggalPanjang($laporan->tanggal_laporan) }}
                </div>
            </div>
        </div>

        {{-- Card 1: Nomor Laporan Pemeriksaan --}}
        <div class="report-card">
            <div class="report-card-title">Nomor Laporan Pemeriksaan</div>
            <div style="font-size: 18px; font-weight: 700; color: var(--color-text-dark); margin-bottom: 4px;">
                {{ $laporan->nomor_laporan }}
            </div>
            <div class="info-label">
                Tanggal Laporan: {{ \App\Http\Controllers\AuditorLaporanController::formatTanggalPanjang($laporan->tanggal_laporan) }}
            </div>
        </div>

        {{-- Card 2: Ringkasan Hasil Audit --}}
        <div class="report-card">
            <div class="report-card-title">Ringkasan Hasil Audit</div>
            <div class="report-card-body">
                {{ $laporan->ringkasan_hasil }}
            </div>
        </div>

        {{-- Card 3: Temuan & Catatan --}}
        <div class="report-card">
            <div class="report-card-title">Temuan & Catatan</div>
            @if ($catatanList && $catatanList->isNotEmpty())
                @foreach ($catatanList as $idx => $cat)
                    <div class="temuan-item">
                        <div class="temuan-item-header">
                            {{ sprintf('%02d', $idx + 1) }} {{ $cat->kategori_temuan }}
                        </div>
                        <div class="temuan-item-desc">
                            {{ $cat->detail_ketidaksesuaian }}
                            <div style="margin-top: 4px; font-size: 11px; color: #103F35; font-weight: 600;">
                                ✓ Telah diverifikasi dan diperbaiki
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="report-card-body">
                    {!! nl2br(e($laporan->temuan)) !!}
                </div>
            @endif
        </div>

        {{-- Card 4: Hasil Pemeriksaan Ulang --}}
        <div class="report-card">
            <div class="report-card-title">Hasil Pemeriksaan Ulang</div>
            <div class="report-card-body">
                {{ $laporan->hasil_pemeriksaan_ulang ?? 'Tidak dilakukan pemeriksaan ulang. Seluruh aspek yang diperiksa telah sesuai pada pemeriksaan awal.' }}
            </div>
        </div>

        {{-- Card 5: Kesimpulan --}}
        <div class="report-card">
            <div class="report-card-title">Kesimpulan</div>
            <div class="kesimpulan-box">
                <span class="kesimpulan-pill">Sesuai</span>
                <span class="kesimpulan-text">{{ $laporan->kesimpulan }}</span>
            </div>
        </div>

        {{-- Bottom Actions --}}
        <div class="action-bar-lap">
            <div>
                <a href="{{ route('auditor.laporan') }}" class="btn-lap-outline">Kembali</a>
            </div>
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <button type="button" class="btn-lap-outline" onclick="window.print()">
                    Pratinjau / Cetak
                </button>
                <a href="{{ route('auditor.laporan.unduh', $laporan->id_laporan) }}" class="btn-lap-primary" style="text-decoration: none; display: inline-flex; align-items: center;">
                    Unduh Laporan (PDF)
                </a>
                @if ($laporan->status_laporan === 'Draf')
                    <a href="{{ route('auditor.laporan.create', $penugasan->id_penugasan ?? $laporan->id_pengajuan) }}" class="btn-lap-primary">
                        Lanjutkan Susun
                    </a>
                @endif
            </div>
        </div>
    @endif

</div>

{{-- ======================================================== --}}
{{-- 4. MODAL KONFIRMASI SIMPAN LAPORAN (FRAME 20.3)           --}}
{{-- ======================================================== --}}
@if ($viewMode === 'form')
<div class="modal-backdrop" id="modalConfirmBackdrop">
    <div class="modal-box">
        <div class="modal-icon-circle">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M14 2H6C4.89543 2 4 2.89543 4 4V20C4 21.1046 4.89543 22 6 22H18C19.1046 22 20 21.1046 20 20V8L14 2Z" stroke="#103F35" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M9 13L11 15L15 11" stroke="#103F35" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div class="modal-title">Simpan Laporan Pemeriksaan?</div>
        <div class="modal-body-text">
            Laporan <strong id="modalNomorLaporanText">{{ $nomorLaporan ?? '' }}</strong> akan disimpan secara permanen dan tersedia untuk Admin LPH. Status pengajuan akan diubah menjadi Selesai. Tindakan ini tidak dapat dibatalkan.
        </div>
        <div class="modal-actions">
            <button type="button" class="btn-lap-outline" onclick="closeConfirmModal()">Batal</button>
            <button type="button" class="btn-lap-primary" onclick="submitLaporan()">Simpan Laporan</button>
        </div>
    </div>
</div>
@endif

@endsection

@section('scripts')
<script>
    function openConfirmModal() {
        var modal = document.getElementById('modalConfirmBackdrop');
        var inputNomor = document.getElementById('inputNomorLaporan');
        var textNomor = document.getElementById('modalNomorLaporanText');
        if (inputNomor && textNomor) {
            textNomor.textContent = inputNomor.value;
        }
        if (modal) {
            modal.classList.add('show');
        }
    }

    function closeConfirmModal() {
        var modal = document.getElementById('modalConfirmBackdrop');
        if (modal) {
            modal.classList.remove('show');
        }
    }

    function saveAsDraft() {
        var actionInput = document.getElementById('formAction');
        if (actionInput) {
            actionInput.value = 'draf';
        }
        var form = document.getElementById('formLaporan');
        if (form) {
            form.submit();
        }
    }

    function submitLaporan() {
        var actionInput = document.getElementById('formAction');
        if (actionInput) {
            actionInput.value = 'simpan';
        }
        var form = document.getElementById('formLaporan');
        if (form) {
            form.submit();
        }
    }
</script>
@endsection
