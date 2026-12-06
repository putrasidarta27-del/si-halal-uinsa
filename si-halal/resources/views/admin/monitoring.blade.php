@extends('layouts.dashboard')

@section('title', 'Monitoring Pemeriksaan • SI-HALAL LPH UINSA')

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

    /* Top Stats Grid (SEMUA 5 Status Pengajuan - Frame 08) */
    .stats-grid-5 {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 1200px) {
        .stats-grid-5 {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    @media (max-width: 768px) {
        .stats-grid-5 {
            grid-template-columns: 1fr;
        }
    }
    .stat-card-mon {
        background: #FFFFFF;
        border: 1px solid var(--border-card);
        border-radius: 10px;
        padding: 16px 18px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    .stat-mon-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
    }
    .stat-mon-line {
        width: 3px;
        height: 14px;
        border-radius: 2px;
    }
    .stat-mon-line.gray { background-color: #6B7280; }
    .stat-mon-line.purple { background-color: #4F46E5; }
    .stat-mon-line.blue { background-color: #2563EB; }
    .stat-mon-line.amber { background-color: #D97706; }
    .stat-mon-line.green { background-color: #103F35; }

    .stat-mon-title {
        font-size: 11px;
        font-weight: 500;
        color: #6A7C70;
    }
    .stat-mon-body {
        display: flex;
        align-items: baseline;
        gap: 8px;
    }
    .stat-mon-number {
        font-size: 28px;
        font-weight: 700;
        color: #203B2E;
        line-height: 1;
    }
    .stat-mon-sub {
        font-size: 11px;
        color: #7B8B7F;
    }

    /* Filter & Search Bar */
    .filter-bar {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 20px 18px 20px;
        flex-wrap: wrap;
    }
    .search-box {
        flex: 1;
        min-width: 280px;
        height: 42px;
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 7px;
        display: flex;
        align-items: center;
        padding: 0 14px;
        gap: 10px;
    }
    .search-box input {
        border: none;
        outline: none;
        width: 100%;
        font-family: inherit;
        font-size: 12px;
        color: #203B2E;
    }
    .search-box input::placeholder {
        color: #7C8B80;
    }
    .filter-select {
        height: 42px;
        padding: 0 16px;
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 7px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 500;
        color: #203B2E;
        outline: none;
        cursor: pointer;
    }

    /* Status Pills */
    .pill-menunggu-verifikasi {
        background-color: #F3F4F6;
        color: #4B5563;
    }
    .pill-ditugaskan-mon {
        background-color: #EEF2FF;
        color: #4F46E5;
    }
    .pill-sedang-diperiksa {
        background-color: #EFF6FF;
        color: #2563EB;
    }
    .pill-perlu-perbaikan {
        background-color: #FEF3C7;
        color: #D97706;
    }
    .pill-selesai {
        background-color: #EDF5EE;
        color: #41805A;
    }

    /* Action Buttons in Table */
    .btn-table-action {
        display: inline-flex;
        align-items: center;
        padding: 6px 14px;
        background-color: #FFFFFF;
        color: #203B2E;
        border: 1px solid #E3EAE5;
        font-size: 11px;
        font-weight: 500;
        border-radius: 5px;
        text-decoration: none;
        transition: all 0.15s;
        cursor: pointer;
    }
    .btn-table-action:hover {
        background-color: #F6F8F6;
        color: #103F35;
        border-color: #CBD9D0;
    }
    .btn-table-action-dark {
        display: inline-flex;
        align-items: center;
        padding: 6px 14px;
        background-color: #103F35;
        color: #FFFFFF;
        border: none;
        font-size: 11px;
        font-weight: 600;
        border-radius: 5px;
        text-decoration: none;
        transition: all 0.15s;
        cursor: pointer;
    }
    .btn-table-action-dark:hover {
        background-color: #0B2B24;
    }

    /* Pagination */
    .pagination-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-top: 1px solid #EDF1EA;
        font-size: 11px;
        color: #6A7C70;
        flex-wrap: wrap;
        gap: 12px;
    }
    .pagination-links {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 10px;
        font-size: 11px;
        font-weight: 500;
        color: #6A7C70;
        background: #FFFFFF;
        border-radius: 5px;
        text-decoration: none;
        min-width: 28px;
        height: 28px;
        transition: all 0.15s;
    }
    .page-btn:hover:not(.disabled) {
        background: #F0F4F1;
        color: #103F35;
    }
    .page-btn.active {
        background: #103F35;
        color: #FFFFFF;
        font-weight: 600;
    }
    .page-btn.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* Detail Page Grid */
    .detail-grid-container {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 20px;
        align-items: start;
    }
    @media (max-width: 992px) {
        .detail-grid-container {
            grid-template-columns: 1fr;
        }
    }

    /* Timeline component */
    .timeline-container {
        position: relative;
        padding-left: 36px;
    }
    .timeline-container::before {
        content: '';
        position: absolute;
        left: 14px;
        top: 14px;
        bottom: 20px;
        width: 2px;
        background: #E5EAE7;
    }
    .timeline-item {
        position: relative;
        margin-bottom: 24px;
    }
    .timeline-item:last-child {
        margin-bottom: 0;
    }
    .timeline-icon-dot {
        position: absolute;
        left: -36px;
        top: 0;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
    }
    .timeline-icon-dot.done {
        background-color: #103F35;
        color: #FFFFFF;
    }
    .timeline-icon-dot.active {
        background-color: #FEF3C7;
        color: #D97706;
        border: 2px solid #F59E0B;
    }
    .timeline-icon-dot.pending {
        background-color: #F3F4F6;
        color: #9CA3AF;
        border: 1px solid #E5E7EB;
    }
    .timeline-title {
        font-size: 12px;
        font-weight: 600;
        color: #203B2E;
    }
    .timeline-meta {
        font-size: 10px;
        color: #7B8B7F;
        margin-top: 3px;
        line-height: 1.4;
    }
</style>
@endsection

@section('content')

    {{-- ========================================================================= --}}
    {{-- 1. VIEW MODE: DAFTAR MONITORING PEMERIKSAAN (Frame 08 & Frame 08.2) --}}
    {{-- ========================================================================= --}}
    @if ($viewMode === 'index')

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Monitoring Pemeriksaan</h2>
                <p>Pantau penugasan, perkembangan, dan tindak lanjut pemeriksaan sertifikasi halal.</p>
            </div>
        </div>

        @if (session('error'))
            <div style="background-color: #FEF2F2; border: 1px solid #F87171; color: #991B1B; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 12px;">
                {{ session('error') }}
            </div>
        @endif

        <!-- 5 Kartu Ringkasan Status Pengajuan (Frame 08) -->
        <div class="stats-grid-5">
            <div class="stat-card-mon">
                <div class="stat-mon-header">
                    <div class="stat-mon-line gray"></div>
                    <div class="stat-mon-title">Menunggu Verifikasi</div>
                </div>
                <div class="stat-mon-body">
                    <div class="stat-mon-number">{{ str_pad($statMenungguVerifikasi, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="stat-mon-sub">pengajuan</div>
                </div>
            </div>

            <div class="stat-card-mon">
                <div class="stat-mon-header">
                    <div class="stat-mon-line purple"></div>
                    <div class="stat-mon-title">Ditugaskan</div>
                </div>
                <div class="stat-mon-body">
                    <div class="stat-mon-number">{{ str_pad($statDitugaskan, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="stat-mon-sub">pengajuan</div>
                </div>
            </div>

            <div class="stat-card-mon">
                <div class="stat-mon-header">
                    <div class="stat-mon-line blue"></div>
                    <div class="stat-mon-title">Sedang Diperiksa</div>
                </div>
                <div class="stat-mon-body">
                    <div class="stat-mon-number">{{ str_pad($statSedangDiperiksa, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="stat-mon-sub">pengajuan</div>
                </div>
            </div>

            <div class="stat-card-mon">
                <div class="stat-mon-header">
                    <div class="stat-mon-line amber"></div>
                    <div class="stat-mon-title">Perlu Perbaikan</div>
                </div>
                <div class="stat-mon-body">
                    <div class="stat-mon-number">{{ str_pad($statPerluPerbaikan, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="stat-mon-sub">pengajuan</div>
                </div>
            </div>

            <div class="stat-card-mon">
                <div class="stat-mon-header">
                    <div class="stat-mon-line green"></div>
                    <div class="stat-mon-title">Selesai</div>
                </div>
                <div class="stat-mon-body">
                    <div class="stat-mon-number">{{ str_pad($statSelesai, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="stat-mon-sub">pengajuan</div>
                </div>
            </div>
        </div>

        <!-- Main Card: Daftar Pemeriksaan -->
        <div class="card" style="padding: 0; overflow: hidden;">
            <div class="card-header-clean" style="padding: 18px 20px 10px 20px; margin-bottom: 0;">
                <div class="card-title-group">
                    <h3 style="font-size: 14px; font-weight: 600; color: #203B2E;">Daftar Pemeriksaan</h3>
                </div>
                <div style="font-size: 10px; color: #7B8B7F;">
                    @if ($pemeriksaanList->isEmpty())
                        0 hasil ditemukan • {{ !empty($statusFilter) ? $statusFilter : 'Semua status pemeriksaan' }}
                    @else
                        {{ $pemeriksaanList->total() }} pengajuan • Data contoh • {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}
                    @endif
                </div>
            </div>

            <!-- Filter & Search Bar -->
            <form action="{{ route('admin.monitoring') }}" method="GET" class="filter-bar">
                <div class="search-box">
                    <img src="{{ asset('images/icon-search.svg') }}" alt="Search" width="18" height="18">
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nomor pengajuan atau nama pelaku usaha...">
                </div>

                <select name="status_pemeriksaan" class="filter-select" onchange="this.form.submit()">
                    <option value="" {{ empty($statusFilter) ? 'selected' : '' }}>Semua status pemeriksaan</option>
                    <option value="Menunggu Verifikasi" {{ ($statusFilter ?? '') === 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="Ditugaskan" {{ ($statusFilter ?? '') === 'Ditugaskan' ? 'selected' : '' }}>Ditugaskan</option>
                    <option value="Sedang Diperiksa" {{ ($statusFilter ?? '') === 'Sedang Diperiksa' ? 'selected' : '' }}>Sedang Diperiksa</option>
                    <option value="Perlu Perbaikan" {{ ($statusFilter ?? '') === 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                    <option value="Selesai" {{ ($statusFilter ?? '') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </form>

            <!-- Table / Empty State (Frame 08.2) -->
            @if ($pemeriksaanList->isEmpty())
                <!-- Tampilan Data Tidak Ditemukan (Frame 08.2) -->
                <div style="padding: 70px 20px 70px 20px; text-align: center;">
                    <div style="width: 52px; height: 52px; margin: 0 auto 16px auto; background-color: #F3F4F6; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <img src="{{ asset('images/icon-search.svg') }}" alt="Search" width="24" height="24" style="opacity: 0.5;">
                    </div>
                    <div style="font-size: 16px; font-weight: 600; color: #203B2E; margin-bottom: 6px;">
                        Data tidak ditemukan
                    </div>
                    <div style="font-size: 12px; color: #6A7C70; max-width: 480px; margin: 0 auto 24px auto; line-height: 1.5;">
                        @if (!empty($search))
                            Tidak ada pengajuan yang sesuai dengan "{{ $search }}". Periksa kata kunci atau atur ulang filter untuk melihat semua pengajuan.
                        @else
                            Tidak ada pengajuan yang sesuai dengan filter yang dipilih. Atur ulang filter untuk melihat semua pengajuan.
                        @endif
                    </div>
                    <a href="{{ route('admin.monitoring') }}" class="btn-action-primary" style="background-color: #103F35; color: #FFFFFF; padding: 10px 24px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block;">
                        Atur Ulang Pencarian & Filter
                    </a>
                </div>

                <div class="pagination-bar">
                    <div>Menampilkan 0 dari 0 hasil • Ringkasan di atas mencakup seluruh pengajuan.</div>
                </div>

            @else
                <!-- Table Pengajuan (Frame 08) -->
                <div class="table-container">
                    <table class="clean-table">
                        <thead>
                            <tr>
                                <th style="padding-left: 20px; width: 150px;">Nomor Pengajuan</th>
                                <th style="width: 220px;">Nama Pelaku Usaha</th>
                                <th style="width: 150px;">Produk</th>
                                <th style="width: 170px;">Auditor yang Ditugaskan</th>
                                <th style="width: 140px;">Tanggal Penugasan</th>
                                <th style="width: 160px;">Status Pemeriksaan</th>
                                <th style="padding-right: 20px; width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pemeriksaanList as $p)
                                <tr>
                                    <td style="padding-left: 20px;">
                                        <span class="code-reg" style="font-weight: 600; color: #103F35;">{{ $p->nomor_pengajuan }}</span>
                                    </td>
                                    <td class="biz-name" style="font-weight: 500; color: #203B2E;">
                                        {{ $p->nama_usaha }}
                                    </td>
                                    <td style="font-size: 11px; color: #4A5B50;">
                                        {{ $p->nama_produk ?? '-' }}
                                    </td>
                                    <td style="font-size: 11px; color: #203B2E;">
                                        {{ $p->nama_auditor ?? 'Belum ditugaskan' }}
                                    </td>
                                    <td style="font-size: 11px; color: #4A5B50;">
                                        {{ $p->tanggal_penugasan ? \Carbon\Carbon::parse($p->tanggal_penugasan)->isoFormat('D MMM Y') : '—' }}
                                    </td>
                                    <td>
                                        @php
                                            $pillClass = match($p->status_pengajuan) {
                                                'Menunggu Verifikasi' => 'pill-menunggu-verifikasi',
                                                'Ditugaskan' => 'pill-ditugaskan-mon',
                                                'Sedang Diperiksa' => 'pill-sedang-diperiksa',
                                                'Perlu Perbaikan' => 'pill-perlu-perbaikan',
                                                'Selesai' => 'pill-selesai',
                                                default => 'pill-menunggu-verifikasi'
                                            };
                                        @endphp
                                        <span class="status-pill {{ $pillClass }}" style="border-radius: 9999px; padding: 4px 12px; font-weight: 500;">
                                            {{ $p->status_pengajuan }}
                                        </span>
                                    </td>
                                    <td style="padding-right: 20px;">
                                        <a href="{{ route('admin.monitoring.show', $p->id_pengajuan) }}" class="btn-table-action" style="padding: 6px 14px;">
                                            Lihat Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Bar -->
                <div class="pagination-bar">
                    <div>
                        Menampilkan {{ $pemeriksaanList->firstItem() ?? 0 }}-{{ $pemeriksaanList->lastItem() ?? 0 }} dari {{ $pemeriksaanList->total() }} pengajuan
                    </div>

                    @if ($pemeriksaanList->hasPages())
                        <div class="pagination-links">
                            @if ($pemeriksaanList->onFirstPage())
                                <span class="page-btn disabled">Sebelumnya</span>
                            @else
                                <a href="{{ $pemeriksaanList->previousPageUrl() }}" class="page-btn">Sebelumnya</a>
                            @endif

                            @foreach ($pemeriksaanList->getUrlRange(1, $pemeriksaanList->lastPage()) as $page => $url)
                                @if ($page == $pemeriksaanList->currentPage())
                                    <span class="page-btn active">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if ($pemeriksaanList->hasMorePages())
                                <a href="{{ $pemeriksaanList->nextPageUrl() }}" class="page-btn">Berikutnya</a>
                            @else
                                <span class="page-btn disabled">Berikutnya</span>
                            @endif
                        </div>
                    @else
                        <div class="pagination-links">
                            <span class="page-btn active">1</span>
                        </div>
                    @endif
                </div>
            @endif
        </div>

    {{-- ========================================================================= --}}
    {{-- 2. VIEW MODE: DETAIL MONITORING PEMERIKSAAN (Frame 08.1) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'detail')

        <!-- Breadcrumb -->
        <div class="breadcrumb-row">
            <a href="{{ route('admin.monitoring') }}">Monitoring Pemeriksaan</a>
            <span class="breadcrumb-separator">/</span>
            <span style="color: #203B2E; font-weight: 500;">{{ $pengajuan->nomor_pengajuan }}</span>
            <span class="breadcrumb-separator">/</span>
            <span>Detail Monitoring</span>
        </div>

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Detail Monitoring</h2>
                <p>{{ $pengajuan->nomor_pengajuan }} • Pantau perkembangan dan tindak lanjut pemeriksaan pengajuan.</p>
            </div>
            <div>
                <a href="{{ route('admin.monitoring') }}" class="btn-table-action" style="padding: 8px 16px; font-size: 12px;">
                    Kembali ke Daftar
                </a>
            </div>
        </div>

        <!-- Card: Perkembangan Pemeriksaan -->
        <div class="card" style="padding: 20px 24px; margin-bottom: 20px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                <h3 style="font-size: 14px; font-weight: 600; color: #203B2E;">Perkembangan Pemeriksaan</h3>
                @php
                    $pillClass = match($pengajuan->status_pengajuan) {
                        'Menunggu Verifikasi' => 'pill-menunggu-verifikasi',
                        'Ditugaskan' => 'pill-ditugaskan-mon',
                        'Sedang Diperiksa' => 'pill-sedang-diperiksa',
                        'Perlu Perbaikan' => 'pill-perlu-perbaikan',
                        'Selesai' => 'pill-selesai',
                        default => 'pill-menunggu-verifikasi'
                    };
                @endphp
                <span class="status-pill {{ $pillClass }}" style="border-radius: 9999px; padding: 4px 12px; font-weight: 500;">
                    {{ $pengajuan->status_pengajuan }}
                </span>
            </div>

            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 12px;">
                <div style="flex: 1; height: 8px; background-color: #E5EAE7; border-radius: 9999px; overflow: hidden;">
                    <div style="height: 100%; width: {{ $progressPercent }}%; background-color: #C4973B; border-radius: 9999px;"></div>
                </div>
                <div style="font-size: 11px; font-weight: 600; color: #203B2E; white-space: nowrap;">
                    {{ $progressPercent }}% • {{ $tahapSelesai }} dari 5 tahap selesai
                </div>
            </div>

            <div style="font-size: 11px; color: #6A7C70;">
                @if ($pengajuan->status_pengajuan === 'Perlu Perbaikan')
                    Menunggu perbaikan dokumen bahan dari pelaku usaha. Batas pengiriman: {{ $batasPengiriman ? \Carbon\Carbon::parse($batasPengiriman)->isoFormat('D MMMM Y') : '24 November 2026' }}.
                @elseif ($pengajuan->status_pengajuan === 'Sedang Diperiksa')
                    Auditor sedang melakukan pemeriksaan dokumen persyaratan dan verifikasi lapangan.
                @elseif ($pengajuan->status_pengajuan === 'Ditugaskan')
                    Auditor telah ditugaskan. Menunggu pelaksanaan jadwal pemeriksaan dokumen dan lapangan.
                @elseif ($pengajuan->status_pengajuan === 'Selesai')
                    Pemeriksaan sertifikasi halal telah selesai dan laporan hasil pemeriksaan telah tersimpan.
                @else
                    Pengajuan menunggu penyelesaian verifikasi administrasi dan pembayaran.
                @endif
            </div>
        </div>

        <div class="detail-grid-container">

            <!-- LEFT COLUMN: Informasi Pelaku Usaha & Riwayat Status / Catatan -->
            <div>
                <!-- Card 1: Informasi Pelaku Usaha & Produk -->
                <div class="card" style="padding: 24px; margin-bottom: 20px;">
                    <h3 style="font-size: 14px; font-weight: 600; color: #203B2E; margin-bottom: 16px;">
                        Informasi Pelaku Usaha & Produk
                    </h3>

                    <div style="margin-bottom: 20px;">
                        <div style="font-size: 16px; font-weight: 700; color: #203B2E;">{{ $pelaku->nama_usaha }}</div>
                        <div style="font-size: 11px; color: #7B8B7F; margin-top: 2px;">
                            NIB {{ $pelaku->nib ?? '9120304056789' }} • {{ $pengajuan->jenis_pengajuan }}
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px 20px;">
                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Penanggung jawab</div>
                            <div style="font-size: 12px; font-weight: 600; color: #203B2E; margin-top: 3px;">
                                {{ $pelaku->nama_penanggung_jawab }}
                            </div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Produk</div>
                            <div style="font-size: 12px; font-weight: 600; color: #203B2E; margin-top: 3px;">
                                {{ $produk->nama_produk ?? '-' }} • {{ $produkCount > 1 ? $produkCount . ' varian' : '3 varian' }}
                            </div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Alamat usaha</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">
                                {{ $pelaku->alamat ?? '-' }}
                            </div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Tanggal penugasan</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">
                                {{ $penugasan && $penugasan->tanggal_penugasan ? \Carbon\Carbon::parse($penugasan->tanggal_penugasan)->isoFormat('D MMMM Y') : '20 November 2026' }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Riwayat Status & Catatan Perbaikan -->
                <div class="card" style="padding: 24px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                        <h3 style="font-size: 14px; font-weight: 600; color: #203B2E;">
                            Riwayat Status & Catatan Perbaikan
                        </h3>
                        <span style="font-size: 10px; color: #7B8B7F;">Terbaru</span>
                    </div>

                    <!-- Highlight Box Catatan Perbaikan (jika ada catatan terbaru) -->
                    @if ($pengajuan->status_pengajuan === 'Perlu Perbaikan' || !empty($latestCatatan))
                        <div style="background-color: #FEF9EE; border: 1px solid #FDE68A; border-radius: 8px; padding: 16px; margin-bottom: 20px;">
                            <div style="font-size: 10px; color: #B45309; margin-bottom: 4px;">
                                {{ $latestCatatan && $latestCatatan->tanggal_pencatatan ? \Carbon\Carbon::parse($latestCatatan->tanggal_pencatatan)->isoFormat('D MMM Y, HH.mm') . ' WIB' : '21 Nov 2026, 14.10 WIB' }} • {{ $auditor->nama ?? 'Dr. Ahmad Fauzi' }}
                            </div>
                            <div style="font-size: 13px; font-weight: 700; color: #92400E; margin-bottom: 6px;">
                                Sedang Diperiksa → Perlu Perbaikan
                            </div>
                            <div style="font-size: 11px; color: #78350F; line-height: 1.5; margin-bottom: 8px;">
                                {{ $latestCatatan->instruksi_perbaikan ?? 'Lengkapi sertifikat halal perisa cokelat dan perbarui daftar bahan untuk seluruh varian keripik pisang.' }}
                            </div>
                            <div style="font-size: 10px; color: #B45309; border-top: 1px dashed #FCD34D; padding-top: 8px;">
                                Tindak lanjut: menunggu unggahan revisi • Tenggat {{ $latestCatatan && $latestCatatan->batas_waktu_revisi ? \Carbon\Carbon::parse($latestCatatan->batas_waktu_revisi)->isoFormat('D MMM Y') : '24 Nov 2026' }}
                            </div>
                        </div>
                    @endif

                    <!-- History Transitions List -->
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        @forelse ($riwayatList as $r)
                            <div style="border-bottom: 1px solid #F3F4F6; padding-bottom: 12px;">
                                <div style="font-size: 10px; color: #9CA3AF; margin-bottom: 2px;">
                                    {{ \Carbon\Carbon::parse($r->waktu_perubahan)->isoFormat('D MMM Y, HH.mm') . ' WIB' }}
                                </div>
                                <div style="font-size: 12px; font-weight: 600; color: #203B2E;">
                                    {{ $r->status_lama ?? 'Menunggu Penugasan' }} → {{ $r->status_baru }}
                                </div>
                                <div style="font-size: 11px; color: #6A7C70; margin-top: 2px;">
                                    {{ $r->nama_pelaku_aksi ?? ($r->role_pelaku_aksi ?? 'Admin LPH') }} • {{ $r->keterangan ?? 'Perubahan status dicatat.' }}
                                </div>
                            </div>
                        @empty
                            <div style="font-size: 11px; color: #9CA3AF; padding: 10px 0;">
                                Belum ada riwayat status tambahan yang tercatat.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Auditor Penanggung Jawab & Timeline -->
            <div>
                <!-- Card 1: Auditor Penanggung Jawab -->
                <div class="card" style="padding: 24px; margin-bottom: 20px;">
                    <h3 style="font-size: 14px; font-weight: 600; color: #203B2E; margin-bottom: 14px;">
                        Auditor Penanggung Jawab
                    </h3>

                    <div style="background-color: #F8FAF9; border: 1px solid #E3EAE5; border-radius: 8px; padding: 16px 18px;">
                        <div style="font-size: 14px; font-weight: 700; color: #203B2E;">
                            {{ $auditor->nama ?? 'Dr. Ahmad Fauzi' }}
                        </div>
                        <div style="font-size: 11px; color: #7B8B7F; margin-top: 2px;">
                            Auditor Halal • {{ $auditor->no_registrasi_auditor ?? 'AH-2024-018' }}
                        </div>
                        <div style="font-size: 11px; color: #103F35; margin-top: 6px;">
                            {{ $auditor->email ?? 'ahmad.fauzi@uinsa.ac.id' }}
                        </div>
                    </div>
                </div>

                <!-- Card 2: Timeline Proses Pemeriksaan -->
                <div class="card" style="padding: 24px;">
                    <h3 style="font-size: 14px; font-weight: 600; color: #203B2E; margin-bottom: 20px;">
                        Timeline Proses Pemeriksaan
                    </h3>

                    <div class="timeline-container">
                        <!-- Tahap 1: Verifikasi pengajuan -->
                        <div class="timeline-item">
                            <div class="timeline-icon-dot done">✓</div>
                            <div class="timeline-title">Verifikasi pengajuan</div>
                            <div class="timeline-meta">20 Nov 2026, 09.00 WIB • Dokumen terverifikasi</div>
                        </div>

                        <!-- Tahap 2: Auditor ditugaskan -->
                        @php
                            $isStage2Done = !empty($penugasan);
                        @endphp
                        <div class="timeline-item">
                            <div class="timeline-icon-dot {{ $isStage2Done ? 'done' : 'pending' }}">
                                {{ $isStage2Done ? '✓' : '2' }}
                            </div>
                            <div class="timeline-title">Auditor ditugaskan</div>
                            <div class="timeline-meta">
                                {{ $penugasan && $penugasan->tanggal_penugasan ? \Carbon\Carbon::parse($penugasan->tanggal_penugasan)->isoFormat('D MMM Y, HH.mm') . ' WIB • Admin LPH' : 'Belum ditugaskan' }}
                            </div>
                        </div>

                        <!-- Tahap 3: Pemeriksaan dokumen & lapangan -->
                        @php
                            $isStage3Done = in_array($pengajuan->status_pengajuan, ['Sedang Diperiksa', 'Perlu Perbaikan', 'Selesai']);
                        @endphp
                        <div class="timeline-item">
                            <div class="timeline-icon-dot {{ $isStage3Done ? 'done' : 'pending' }}">
                                {{ $isStage3Done ? '✓' : '3' }}
                            </div>
                            <div class="timeline-title">Pemeriksaan dokumen & lapangan</div>
                            <div class="timeline-meta">
                                21 Nov 2026, 09.00 WIB • {{ $auditor->nama ?? 'Dr. Ahmad Fauzi' }}
                            </div>
                        </div>

                        <!-- Tahap 4: Perbaikan pelaku usaha -->
                        @php
                            $isStage4Active = ($pengajuan->status_pengajuan === 'Perlu Perbaikan');
                            $isStage4Done = ($pengajuan->status_pengajuan === 'Selesai');
                        @endphp
                        <div class="timeline-item">
                            <div class="timeline-icon-dot {{ $isStage4Done ? 'done' : ($isStage4Active ? 'active' : 'pending') }}">
                                {{ $isStage4Done ? '✓' : '4' }}
                            </div>
                            <div class="timeline-title">Perbaikan pelaku usaha</div>
                            <div class="timeline-meta">
                                @if ($isStage4Active)
                                    21 Nov 2026, 14.10 WIB • Menunggu revisi
                                @elseif ($isStage4Done)
                                    Perbaikan telah diverifikasi
                                @else
                                    Belum diperlukan perbaikan
                                @endif
                            </div>
                        </div>

                        <!-- Tahap 5: Pemeriksaan selesai -->
                        @php
                            $isStage5Done = ($pengajuan->status_pengajuan === 'Selesai');
                        @endphp
                        <div class="timeline-item">
                            <div class="timeline-icon-dot {{ $isStage5Done ? 'done' : 'pending' }}">
                                {{ $isStage5Done ? '✓' : '5' }}
                            </div>
                            <div class="timeline-title">Pemeriksaan selesai</div>
                            <div class="timeline-meta">
                                @if ($isStage5Done)
                                    Laporan hasil pemeriksaan telah diterbitkan
                                @else
                                    Menunggu perbaikan dan verifikasi akhir
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    {{-- ========================================================================= --}}
    {{-- 3. VIEW MODE: GAGAL MEMUAT DASHBOARD (Frame 08.3) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'error')

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Monitoring Pemeriksaan</h2>
                <p>Pantau penugasan, perkembangan, dan tindak lanjut pemeriksaan sertifikasi halal.</p>
            </div>
        </div>

        <div class="card" style="padding: 70px 24px; text-align: center; margin-top: 20px;">
            <div style="width: 56px; height: 56px; margin: 0 auto 18px auto; background-color: #FEF2F2; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #EF4444; font-size: 26px; font-weight: 700;">
                !
            </div>

            <h3 style="font-size: 20px; font-weight: 700; color: #203B2E; margin-bottom: 8px;">
                Gagal memuat dashboard
            </h3>
            <p style="font-size: 12px; color: #6A7C70; max-width: 500px; margin: 0 auto 24px auto; line-height: 1.6;">
                Ringkasan dan daftar pemeriksaan belum berhasil dimuat.<br>
                Periksa koneksi internet Anda, lalu coba muat ulang halaman ini.
            </p>

            <div style="display: flex; align-items: center; justify-content: center; gap: 12px; margin-bottom: 24px;">
                <a href="{{ route('admin.monitoring') }}" class="btn-action-primary" style="background-color: #103F35; color: #FFFFFF; padding: 10px 24px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none;">
                    Coba Lagi
                </a>

                <a href="{{ route('admin.dashboard') }}" class="btn-table-action" style="padding: 10px 22px; font-size: 12px;">
                    Kembali ke Dashboard
                </a>
            </div>

            <div style="background-color: #F8FAF9; border: 1px solid #E3EAE5; border-radius: 8px; padding: 10px 20px; display: inline-block; font-size: 11px; color: #6A7C70; margin-bottom: 16px;">
                Data pengajuan Anda tetap tersimpan dan tidak berubah.
            </div>

            <div style="font-size: 11px; color: #7B8B7F;">
                Jika kendala berlanjut, hubungi pengelola sistem LPH UINSA.
            </div>
        </div>

    @endif

@endsection
