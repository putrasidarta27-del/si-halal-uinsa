@extends('layouts.dashboard')

@section('title', 'Laporan Pemeriksaan • SI-HALAL LPH UINSA')

@section('extra-css')
<style>
    /* Breadcrumb */
    .breadcrumb-row {
        font-size: 12px;
        color: #6A7C70;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .breadcrumb-row a {
        color: #203B2E;
        text-decoration: none;
    }
    .breadcrumb-row a:hover {
        color: #103F35;
        text-decoration: underline;
    }
    .breadcrumb-separator {
        color: #A3B5AA;
        font-size: 11px;
    }

    /* Top Stats Grid */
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
    .stat-card-lap {
        background: #FFFFFF;
        border: 1px solid var(--border-card);
        border-radius: 10px;
        padding: 16px 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    .stat-lap-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
    }
    .stat-lap-line {
        width: 3px;
        height: 14px;
        border-radius: 2px;
    }
    .stat-lap-title {
        font-size: 11px;
        color: #6A7C70;
        font-weight: 500;
    }
    .stat-lap-val {
        font-size: 24px;
        font-weight: 700;
        color: #203B2E;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .stat-lap-sub {
        font-size: 11px;
        color: #6A7C70;
    }

    /* Status Badges */
    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }
    .badge-green {
        background-color: #ECFDF5;
        color: #047857;
        border: 1px solid #D1FAE5;
    }
    .badge-amber {
        background-color: #FFFBEB;
        color: #B45309;
        border: 1px solid #FEF3C7;
    }
    .badge-gray {
        background-color: #F3F4F6;
        color: #6B7280;
        border: 1px solid #E5E7EB;
    }

    /* Filters */
    .filter-input {
        padding: 8px 12px;
        border: 1px solid #E3EAE5;
        border-radius: 6px;
        font-size: 12px;
        color: #203B2E;
        background-color: #FFFFFF;
        outline: none;
    }
    .filter-input:focus {
        border-color: #103F35;
    }
    .filter-select {
        padding: 8px 12px;
        border: 1px solid #E3EAE5;
        border-radius: 6px;
        font-size: 12px;
        color: #203B2E;
        background-color: #FFFFFF;
        outline: none;
        cursor: pointer;
    }
    .filter-select:focus {
        border-color: #103F35;
    }

    /* Detail Document Card */
    .doc-container {
        background: #FFFFFF;
        border: 1px solid var(--border-card);
        border-radius: 12px;
        padding: 32px;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03);
        margin-bottom: 20px;
    }
    .doc-gold-divider {
        border-bottom: 2px solid #D4AF37;
        margin: 16px 0 24px 0;
    }
    .doc-info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px 32px;
        margin-bottom: 28px;
    }
    @media (max-width: 768px) {
        .doc-info-grid {
            grid-template-columns: 1fr;
        }
    }
    .doc-info-label {
        font-size: 11px;
        color: #6A7C70;
        margin-bottom: 4px;
    }
    .doc-info-value {
        font-size: 13px;
        font-weight: 700;
        color: #203B2E;
    }

    .doc-section-title {
        font-size: 13px;
        font-weight: 700;
        color: #203B2E;
        margin-bottom: 8px;
    }
    .doc-section-text {
        font-size: 12px;
        color: #203B2E;
        line-height: 1.65;
    }

    .doc-box-ulang {
        background-color: #F8FAF9;
        border: 1px solid #E3EAE5;
        border-radius: 8px;
        padding: 16px 20px;
        margin-top: 24px;
        margin-bottom: 28px;
    }
    .doc-box-ulang .box-title {
        font-size: 12px;
        font-weight: 700;
        color: #203B2E;
        margin-bottom: 6px;
    }
    .doc-box-ulang .box-text {
        font-size: 12px;
        color: #203B2E;
        line-height: 1.6;
    }

    .doc-footer-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 20px;
        border-top: 1px solid #EAEFEA;
    }

    /* Bottom Info Banner */
    .bottom-info-banner {
        font-size: 11px;
        color: #6A7C70;
        margin-top: 20px;
    }
</style>
@endsection

@section('content')

    {{-- ========================================================================= --}}
    {{-- 1. VIEW MODE: DAFTAR LAPORAN (Frame 11) --}}
    {{-- ========================================================================= --}}
    @if ($viewMode === 'index')

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Laporan Pemeriksaan</h2>
                <p>Lihat hasil pemeriksaan halal yang telah disimpan oleh Auditor.</p>
            </div>
            <div style="font-size: 12px; color: #6A7C70;">
                Data contoh • {{ date('d F Y') }}
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success" style="background-color: #DEF7EC; color: #03543F; border: 1px solid #BCF0DA; border-radius: 8px; padding: 12px 16px; margin-bottom: 20px; font-size: 13px;">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger" style="background-color: #FDE8E8; color: #9B1C1C; border: 1px solid #F8B4B4; border-radius: 8px; padding: 12px 16px; margin-bottom: 20px; font-size: 13px;">
                {{ session('error') }}
            </div>
        @endif

        <!-- Top 2 Summary Cards -->
        <div class="stats-grid-2">
            <div class="stat-card-lap">
                <div class="stat-lap-header">
                    <div class="stat-lap-line" style="background-color: #103F35;"></div>
                    <div class="stat-lap-title">Seluruh laporan</div>
                </div>
                <div class="stat-lap-val">{{ $totalLaporan }}</div>
                <div class="stat-lap-sub">Laporan tersimpan oleh Auditor</div>
            </div>

            <div class="stat-card-lap">
                <div class="stat-lap-header">
                    <div class="stat-lap-line" style="background-color: #D4AF37;"></div>
                    <div class="stat-lap-title">Laporan terbaru</div>
                </div>
                <div class="stat-lap-val">{{ $recentCount }}</div>
                <div class="stat-lap-sub">Disimpan hari ini • {{ date('d F Y') }}</div>
            </div>
        </div>

        <!-- Main Card -->
        <div class="card" style="margin-bottom: 24px;">
            <!-- Header Row -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 12px;">
                <h3 style="font-size: 15px; font-weight: 700; color: #203B2E; margin: 0;">
                    Daftar Laporan Pemeriksaan
                </h3>
                <div style="font-size: 11px; font-weight: 600; color: #B45309;">
                    Akses Admin: hanya lihat
                </div>
            </div>

            <!-- Filter Row -->
            <form method="GET" action="{{ route('admin.laporan') }}" style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 14px; margin-bottom: 20px;">
                <!-- Pencarian -->
                <div>
                    <label style="font-size: 11px; color: #6A7C70; display: block; margin-bottom: 4px;">Pencarian</label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); display: flex; align-items: center;">
                            <img src="{{ asset('images/icon-search.svg') }}" alt="Cari" width="14" height="14">
                        </span>
                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Cari nomor pengajuan atau nama pelaku usaha..."
                               class="filter-input"
                               style="width: 100%; padding-left: 34px;">
                    </div>
                </div>

                <!-- Status Laporan -->
                <div>
                    <label style="font-size: 11px; color: #6A7C70; display: block; margin-bottom: 4px;">Status laporan</label>
                    <select name="status" class="filter-select" style="width: 100%;" onchange="this.form.submit()">
                        <option value="">Semua status</option>
                        <option value="Selesai" {{ $status === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Perlu tindak lanjut" {{ ($status === 'Perlu tindak lanjut' || $status === 'Perlu Tindak Lanjut') ? 'selected' : '' }}>Perlu tindak lanjut</option>
                    </select>
                </div>

                <!-- Tanggal Laporan -->
                <div>
                    <label style="font-size: 11px; color: #6A7C70; display: block; margin-bottom: 4px;">Tanggal laporan</label>
                    <select name="tanggal" class="filter-select" style="width: 100%;" onchange="this.form.submit()">
                        <option value="">Semua tanggal</option>
                        <option value="hari_ini" {{ $tanggal === 'hari_ini' ? 'selected' : '' }}>Hari ini</option>
                        <option value="7_hari" {{ $tanggal === '7_hari' ? 'selected' : '' }}>7 hari terakhir</option>
                        <option value="30_hari" {{ $tanggal === '30_hari' ? 'selected' : '' }}>30 hari terakhir</option>
                    </select>
                </div>
            </form>

            <!-- Table -->
            <div style="overflow-x: auto;">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Nomor Laporan</th>
                            <th>Nomor Pengajuan</th>
                            <th>Nama Pelaku Usaha</th>
                            <th>Produk</th>
                            <th>Auditor</th>
                            <th>Tanggal Laporan</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($laporanList as $lap)
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: #203B2E; margin-bottom: 3px;">
                                        {{ $lap->nomor_laporan }}
                                    </div>
                                    <div>
                                        @if ($lap->hasil_laporan === 'Selesai')
                                            <span class="badge-status badge-green">
                                                Selesai
                                            </span>
                                        @else
                                            <span class="badge-status badge-amber">
                                                Perlu tindak lanjut
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td style="font-weight: 500; color: #203B2E;">
                                    <a href="{{ route('admin.pengajuan.show', $lap->id_pengajuan) }}" style="color: inherit; text-decoration: none;">
                                        {{ $lap->nomor_pengajuan }}
                                    </a>
                                </td>
                                <td style="color: #203B2E;">
                                    {{ $lap->nama_usaha }}
                                </td>
                                <td style="color: #6A7C70;">
                                    {{ $lap->nama_produk ?? '-' }}
                                </td>
                                <td style="color: #203B2E; font-size: 12px;">
                                    {{ $lap->nama_auditor }}
                                </td>
                                <td style="color: #6A7C70; font-size: 12px;">
                                    {{ \App\Http\Controllers\LaporanController::formatTanggalSingkat($lap->tanggal_laporan) }}
                                </td>
                                <td style="text-align: right;">
                                    <a href="{{ route('admin.laporan.show', $lap->id_laporan) }}"
                                       class="btn-action-primary"
                                       style="background-color: #103F35; color: #FFFFFF; padding: 6px 14px; border-radius: 6px; font-size: 11px; font-weight: 600; text-decoration: none; display: inline-block;">
                                        Detail Laporan
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 40px 16px; color: #6A7C70;">
                                    Tidak ada laporan yang sesuai pencarian atau filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Table Footer & Pagination -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px; flex-wrap: wrap; gap: 12px; font-size: 12px; color: #6A7C70;">
                <div>
                    Menampilkan {{ $laporanList->firstItem() ?? 0 }}-{{ $laporanList->lastItem() ?? 0 }} dari {{ $laporanList->total() }} laporan
                </div>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <span>Halaman {{ $laporanList->currentPage() }} dari {{ $laporanList->lastPage() }}</span>
                    <div>
                        {{ $laporanList->links() }}
                    </div>
                </div>
            </div>
        </div>

        <div class="bottom-info-banner">
            Admin hanya dapat melihat laporan yang telah disimpan oleh Auditor. Hasil pemeriksaan tidak dapat diubah.
        </div>

    {{-- ========================================================================= --}}
    {{-- 2. VIEW MODE: DETAIL LAPORAN (Frame 11.2, 11.3, 11.4, 11.5) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'detail')

        <!-- Breadcrumb -->
        <div class="breadcrumb-row">
            <a href="{{ route('admin.laporan') }}">Laporan Pemeriksaan</a>
            <span class="breadcrumb-separator">/</span>
            <span style="color: #203B2E; font-weight: 500;">Detail laporan</span>
        </div>

        <!-- Page Header -->
        <div class="welcome-row" style="margin-bottom: 20px;">
            <div class="welcome-text">
                <h2>Detail Laporan</h2>
                <p>Dokumen hasil pemeriksaan yang telah disimpan oleh Auditor.</p>
            </div>
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <a href="{{ route('admin.laporan') }}" class="btn-table-action" style="padding: 8px 16px; font-size: 12px; text-decoration: none;">
                    ‹ Kembali ke Daftar
                </a>
                <a href="{{ route('admin.laporan.unduh', $laporan->id_laporan) }}" class="btn-table-action" style="padding: 8px 16px; font-size: 12px; text-decoration: none; background-color: #103F35; color: #FFFFFF; border-color: #103F35; font-weight: 600;">
                    Unduh Laporan (PDF)
                </a>
            </div>
        </div>

        @if(session('error'))
            <div class="alert alert-danger" style="background-color: #FDE8E8; color: #9B1C1C; border: 1px solid #F8B4B4; border-radius: 8px; padding: 12px 16px; margin-bottom: 20px; font-size: 13px;">
                {{ session('error') }}
            </div>
        @endif

        <!-- Document Sheet Card -->
        <div class="doc-container">
            <!-- Top Document Title -->
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px;">
                <div>
                    <div style="font-size: 18px; font-weight: 700; color: #203B2E; line-height: 1.2;">
                        LPH UINSA
                    </div>
                    <div style="font-size: 11px; color: #6A7C70; margin-top: 3px;">
                        Lembaga Pemeriksa Halal • UIN Sunan Ampel Surabaya
                    </div>
                </div>

                <div style="text-align: right;">
                    <div style="font-size: 11px; font-weight: 700; color: #203B2E; letter-spacing: 0.5px;">
                        LAPORAN PEMERIKSAAN HALAL
                    </div>
                    <div style="font-size: 16px; font-weight: 700; color: #203B2E; margin-top: 2px;">
                        {{ $laporan->nomor_laporan }}
                    </div>
                </div>
            </div>

            <!-- Gold Divider -->
            <div class="doc-gold-divider"></div>

            <!-- 2-Column Info Grid -->
            <div class="doc-info-grid">
                <div>
                    <div class="doc-info-label">Nama pelaku usaha</div>
                    <div class="doc-info-value">{{ $laporan->nama_usaha }}</div>
                </div>

                <div>
                    <div class="doc-info-label">Produk</div>
                    <div class="doc-info-value">{{ $laporan->nama_produk ?? 'Produk Halal' }}</div>
                </div>

                <div>
                    <div class="doc-info-label">Nomor pengajuan</div>
                    <div class="doc-info-value">
                        <a href="{{ route('admin.pengajuan.show', $laporan->id_pengajuan) }}" style="color: #103F35; text-decoration: underline;">
                            {{ $laporan->nomor_pengajuan }}
                        </a>
                    </div>
                </div>

                <div>
                    <div class="doc-info-label">Auditor pemeriksa</div>
                    <div class="doc-info-value">{{ $laporan->nama_auditor }}</div>
                </div>

                <div>
                    <div class="doc-info-label">Tanggal pemeriksaan awal</div>
                    <div class="doc-info-value">
                        {{ \App\Http\Controllers\LaporanController::formatTanggalPanjang($laporan->tanggal_pemeriksaan ?? $laporan->tanggal_laporan) }}
                    </div>
                </div>

                <div>
                    <div class="doc-info-label">Tanggal laporan</div>
                    <div class="doc-info-value">
                        {{ \App\Http\Controllers\LaporanController::formatTanggalPanjang($laporan->tanggal_laporan) }}
                    </div>
                </div>
            </div>

            <!-- Section: Ringkasan hasil pemeriksaan -->
            <div style="margin-bottom: 24px;">
                <div class="doc-section-title">Ringkasan hasil pemeriksaan</div>
                <div class="doc-section-text">
                    {{ $laporan->ringkasan_hasil }}
                </div>
            </div>

            <!-- Section: Temuan & Kesimpulan (2 Columns) -->
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; margin-bottom: 24px;">
                <div>
                    <div class="doc-section-title">Temuan pemeriksaan</div>
                    <div class="doc-section-text">
                        @if(str_contains($laporan->temuan, '1.') || str_contains($laporan->temuan, '2.'))
                            <div style="line-height: 1.65;">
                                {!! nl2br(e($laporan->temuan)) !!}
                            </div>
                        @else
                            {{ $laporan->temuan }}
                        @endif
                    </div>
                </div>

                <div>
                    <div class="doc-section-title">Kesimpulan pemeriksaan</div>
                    <div class="doc-section-text">
                        {{ $laporan->kesimpulan }}
                    </div>
                </div>
            </div>

            <!-- Section: Hasil pemeriksaan ulang (Box) -->
            <div class="doc-box-ulang">
                <div class="box-title">Hasil pemeriksaan ulang</div>
                <div class="box-text">
                    {{ $laporan->hasil_pemeriksaan_ulang ?? 'Tidak dilakukan pemeriksaan ulang. Seluruh aspek yang diperiksa telah sesuai pada pemeriksaan awal.' }}
                </div>
            </div>

            <!-- Document Footer -->
            <div class="doc-footer-row">
                <div>
                    @if ($laporan->hasil_laporan === 'Selesai')
                        <span class="badge-status badge-green" style="padding: 5px 12px; font-size: 11px;">
                            Selesai
                        </span>
                    @else
                        <span class="badge-status badge-amber" style="padding: 5px 12px; font-size: 11px;">
                            Perlu tindak lanjut
                        </span>
                    @endif
                </div>

                <div style="font-size: 11px; color: #6A7C70;">
                    Disimpan oleh {{ $laporan->nama_auditor }} • {{ \App\Http\Controllers\LaporanController::formatWaktuLengkap($laporan->waktu_disimpan ?? $laporan->tanggal_laporan) }}
                </div>
            </div>
        </div>

        <div class="bottom-info-banner">
            Akses Admin hanya untuk melihat. Isi dan hasil pemeriksaan dikelola oleh Auditor.
        </div>

    {{-- ========================================================================= --}}
    {{-- 3. VIEW MODE: BELUM ADA LAPORAN (Frame 11.6) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'empty')

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Laporan Pemeriksaan</h2>
                <p>Lihat hasil pemeriksaan halal yang telah disimpan oleh Auditor.</p>
            </div>
            <div style="font-size: 12px; color: #6A7C70;">
                Data contoh • {{ date('d F Y') }}
            </div>
        </div>

        <!-- Top 2 Summary Cards (0) -->
        <div class="stats-grid-2">
            <div class="stat-card-lap">
                <div class="stat-lap-header">
                    <div class="stat-lap-line" style="background-color: #103F35;"></div>
                    <div class="stat-lap-title">Seluruh laporan</div>
                </div>
                <div class="stat-lap-val">0</div>
                <div class="stat-lap-sub">Belum ada laporan tersimpan</div>
            </div>

            <div class="stat-card-lap">
                <div class="stat-lap-header">
                    <div class="stat-lap-line" style="background-color: #D4AF37;"></div>
                    <div class="stat-lap-title">Laporan terbaru</div>
                </div>
                <div class="stat-lap-val">0</div>
                <div class="stat-lap-sub">Belum ada laporan hari ini</div>
            </div>
        </div>

        <!-- Empty Main Card -->
        <div class="card" style="margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
                <h3 style="font-size: 15px; font-weight: 700; color: #203B2E; margin: 0;">
                    Daftar Laporan Pemeriksaan
                </h3>
                <div style="font-size: 11px; font-weight: 600; color: #B45309;">
                    Akses Admin: hanya lihat
                </div>
            </div>

            <!-- Filter Row Disabled/Placeholder -->
            <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 14px; margin-bottom: 30px;">
                <div>
                    <label style="font-size: 11px; color: #6A7C70; display: block; margin-bottom: 4px;">Pencarian</label>
                    <input type="text" placeholder="Cari nomor pengajuan atau nama pelaku usaha..." class="filter-input" style="width: 100%;" disabled>
                </div>
                <div>
                    <label style="font-size: 11px; color: #6A7C70; display: block; margin-bottom: 4px;">Status laporan</label>
                    <select class="filter-select" style="width: 100%;" disabled>
                        <option>Semua status</option>
                    </select>
                </div>
                <div>
                    <label style="font-size: 11px; color: #6A7C70; display: block; margin-bottom: 4px;">Tanggal laporan</label>
                    <select class="filter-select" style="width: 100%;" disabled>
                        <option>Semua tanggal</option>
                    </select>
                </div>
            </div>

            <!-- Centered Empty Content -->
            <div style="padding: 40px 24px 60px 24px; text-align: center;">
                <div style="width: 56px; height: 56px; margin: 0 auto 18px auto; background-color: #F0F4F2; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #103F35;">
                    <img src="{{ asset('images/icon-chart.svg') }}" alt="Laporan" width="26" height="26">
                </div>

                <h3 style="font-size: 18px; font-weight: 700; color: #203B2E; margin-bottom: 8px;">
                    Belum ada laporan pemeriksaan
                </h3>
                <p style="font-size: 12px; color: #6A7C70; max-width: 480px; margin: 0 auto 20px auto; line-height: 1.6;">
                    Laporan akan muncul setelah Auditor menyimpan hasil pemeriksaan.<br>
                    Admin hanya dapat melihat dan mengakses laporan yang sudah tersimpan.
                </p>

                <div style="background-color: #FFFDF7; border: 1px solid #FEF3C7; border-radius: 8px; padding: 12px 20px; display: inline-block; font-size: 12px; color: #92400E; max-width: 500px; line-height: 1.5; margin-bottom: 24px;">
                    Tidak ada tindakan pembuatan atau perubahan laporan untuk Admin.
                </div>

                <div style="font-size: 11px; color: #6A7C70;">
                    0 laporan tersedia
                </div>
            </div>
        </div>

        <div class="bottom-info-banner">
            Admin hanya dapat melihat laporan yang telah disimpan oleh Auditor. Hasil pemeriksaan tidak dapat diubah.
        </div>

    {{-- ========================================================================= --}}
    {{-- 4. VIEW MODE: GAGAL DIMUAT (Frame 11.1) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'error')

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Laporan Pemeriksaan</h2>
                <p>Lihat hasil pemeriksaan halal yang telah disimpan oleh Auditor.</p>
            </div>
            <div style="font-size: 12px; color: #6A7C70;">
                Data contoh • {{ date('d F Y') }}
            </div>
        </div>

        <!-- Top 2 Summary Cards (—) -->
        <div class="stats-grid-2">
            <div class="stat-card-lap">
                <div class="stat-lap-header">
                    <div class="stat-lap-line" style="background-color: #103F35;"></div>
                    <div class="stat-lap-title">Seluruh laporan</div>
                </div>
                <div class="stat-lap-val" style="color: #6A7C70;">—</div>
                <div class="stat-lap-sub">Data belum tersedia</div>
            </div>

            <div class="stat-card-lap">
                <div class="stat-lap-header">
                    <div class="stat-lap-line" style="background-color: #D4AF37;"></div>
                    <div class="stat-lap-title">Laporan terbaru</div>
                </div>
                <div class="stat-lap-val" style="color: #6A7C70;">—</div>
                <div class="stat-lap-sub">Data belum tersedia</div>
            </div>
        </div>

        <!-- Error Card -->
        <div class="card" style="margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
                <h3 style="font-size: 15px; font-weight: 700; color: #203B2E; margin: 0;">
                    Daftar Laporan Pemeriksaan
                </h3>
                <div style="font-size: 11px; font-weight: 600; color: #B45309;">
                    Akses Admin: hanya lihat
                </div>
            </div>

            <!-- Centered Error Box -->
            <div style="padding: 50px 24px; text-align: center;">
                <div style="width: 56px; height: 56px; margin: 0 auto 18px auto; background-color: #FEF2F2; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #EF4444; font-size: 26px; font-weight: 700;">
                    !
                </div>

                <h3 style="font-size: 18px; font-weight: 700; color: #203B2E; margin-bottom: 8px;">
                    Laporan gagal dimuat
                </h3>
                <p style="font-size: 12px; color: #6A7C70; max-width: 480px; margin: 0 auto 20px auto; line-height: 1.6;">
                    Terjadi kendala saat mengambil daftar laporan.<br>
                    Periksa koneksi internet Anda, lalu coba lagi.
                </p>

                <div style="margin-bottom: 16px;">
                    <a href="{{ url()->current() }}" class="btn-action-primary" style="background-color: #103F35; color: #FFFFFF; padding: 10px 24px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block;">
                        Coba Lagi
                    </a>
                </div>

                <div style="font-size: 11px; color: #6A7C70; margin-bottom: 36px;">
                    Laporan yang telah disimpan Auditor tetap aman.
                </div>

                <div style="font-size: 11px; color: #8C9E92;">
                    Status: Tidak dapat terhubung ke layanan laporan
                </div>
            </div>
        </div>

        <div class="bottom-info-banner">
            Admin hanya dapat melihat laporan yang telah disimpan oleh Auditor. Hasil pemeriksaan tidak dapat diubah.
        </div>

    {{-- ========================================================================= --}}
    {{-- 5. VIEW MODE: TIDAK DITEMUKAN --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'not_found')

        <!-- Breadcrumb -->
        <div class="breadcrumb-row">
            <a href="{{ route('admin.laporan') }}">Laporan Pemeriksaan</a>
            <span class="breadcrumb-separator">/</span>
            <span style="color: #203B2E; font-weight: 500;">Detail laporan</span>
        </div>

        <div class="card" style="padding: 70px 24px; text-align: center; margin-top: 20px;">
            <div style="width: 56px; height: 56px; margin: 0 auto 18px auto; background-color: #F3F4F6; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #6B7280; font-size: 24px;">
                ?
            </div>

            <h3 style="font-size: 18px; font-weight: 700; color: #203B2E; margin-bottom: 8px;">
                Laporan Tidak Ditemukan
            </h3>
            <p style="font-size: 12px; color: #6A7C70; max-width: 480px; margin: 0 auto 20px auto; line-height: 1.6;">
                Laporan pemeriksaan yang Anda cari tidak ditemukan dalam sistem.
            </p>

            <div>
                <a href="{{ route('admin.laporan') }}" class="btn-action-primary" style="background-color: #103F35; color: #FFFFFF; padding: 10px 22px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block;">
                    ‹ Kembali ke Daftar
                </a>
            </div>
        </div>

    @endif

@endsection
