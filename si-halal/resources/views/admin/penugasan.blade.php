@extends('layouts.dashboard')

@section('title', 'Penugasan Auditor • SI-HALAL LPH UINSA')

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
    .stats-grid-3 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }
    .stat-card-penugasan {
        background: #FFFFFF;
        border: 1px solid var(--border-card);
        border-radius: 10px;
        padding: 20px 24px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    .stat-card-penugasan.siap {
        border-left: 4px solid #C4973B;
    }
    .stat-card-penugasan.sudah {
        border-left: 4px solid #103F35;
    }
    .stat-card-penugasan.auditor {
        border-left: 4px solid #103F35;
    }
    .stat-penugasan-title {
        font-size: 12px;
        font-weight: 500;
        color: #6A7C70;
    }
    .stat-penugasan-body {
        display: flex;
        align-items: baseline;
        gap: 16px;
        margin-top: 10px;
    }
    .stat-penugasan-number {
        font-size: 32px;
        font-weight: 700;
        line-height: 1;
        color: #203B2E;
    }
    .stat-penugasan-number.green {
        color: #103F35;
    }
    .stat-penugasan-sub {
        font-size: 11px;
        color: #6A7C70;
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
    .pagination-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 20px;
        border-top: 1px solid #EDF1EA;
        font-size: 11px;
        color: #6A7C70;
        flex-wrap: wrap;
        gap: 12px;
    }
    .pagination-summary {
        display: flex;
        align-items: center;
        gap: 4px;
        line-height: 1.5;
    }
    .pagination-summary strong {
        color: #203B2E;
        font-weight: 600;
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
        min-width: 32px;
        height: 32px;
        padding: 0 10px;
        border: 1px solid #E3EAE5;
        border-radius: 6px;
        background: #FFFFFF;
        color: #53665A;
        font-size: 11px;
        font-weight: 500;
        text-decoration: none;
        transition: background-color 0.15s, color 0.15s, border-color 0.15s;
    }
    a.page-btn:hover {
        border-color: #AFC2B5;
        background: #F3F7F4;
        color: #103F35;
    }
    a.page-btn:focus-visible {
        outline: 2px solid #103F35;
        outline-offset: 2px;
    }
    .page-btn.active {
        border-color: #103F35;
        background: #103F35;
        color: #FFFFFF;
        font-weight: 600;
    }
    .page-btn.disabled {
        background: #F7F9F7;
        color: #A3B5AA;
        cursor: not-allowed;
    }

    /* Status Pills */
    .pill-ditugaskan {
        background-color: #EDF5EE;
        color: #41805A;
    }
    .pill-ditugaskan .status-dot {
        background-color: #41805A;
    }
    .pill-siap-ditugaskan {
        background-color: #FAF2DE;
        color: #89661E;
    }
    .pill-siap-ditugaskan .status-dot {
        background-color: #89661E;
    }
    .pill-tertunda {
        background-color: #F3F4F6;
        color: #6B7280;
    }
    .pill-tertunda .status-dot {
        background-color: #6B7280;
    }
    .pill-terverifikasi {
        background-color: #EDF5EE;
        color: #41805A;
    }
    .pill-terverifikasi .status-dot {
        background-color: #41805A;
    }
    .pill-belum-terverifikasi {
        background-color: #FAF2DE;
        color: #89661E;
    }
    .pill-belum-terverifikasi .status-dot {
        background-color: #89661E;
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
    .btn-table-action:hover:not(:disabled) {
        background-color: #F6F8F6;
        color: #103F35;
        border-color: #CBD9D0;
    }
    .btn-table-tugaskan {
        display: inline-flex;
        align-items: center;
        padding: 6px 16px;
        background-color: #103F35;
        color: #FFFFFF;
        font-size: 11px;
        font-weight: 600;
        border-radius: 5px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.15s;
    }
    .btn-table-tugaskan:hover:not(:disabled) {
        background-color: #0B2B24;
    }
    .btn-table-tugaskan:disabled {
        background-color: #F3F4F6;
        color: #9CA3AF;
        border: 1px solid #E5E7EB;
        cursor: not-allowed;
    }

    /* Notice Bottom Strip */
    .notice-box-bottom {
        background-color: #F6F8F6;
        border: 1px solid #E3EAE5;
        border-radius: 8px;
        padding: 12px 20px;
        font-size: 11px;
        color: #6A7C70;
        margin-top: 20px;
    }

    /* Detail Page Grid */
    .detail-grid-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        align-items: start;
    }
    @media (max-width: 992px) {
        .detail-grid-container {
            grid-template-columns: 1fr;
        }
        .stats-grid-3 {
            grid-template-columns: 1fr;
        }
    }

    /* Modal Styles */
    .modal-backdrop {
        position: fixed;
        inset: 0;
        background-color: rgba(0, 0, 0, 0.45);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 20px;
    }
    .modal-card-box {
        background: #FFFFFF;
        border-radius: 12px;
        width: 100%;
        max-width: 480px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        padding: 28px;
        animation: fadeInModal 0.2s ease-out;
    }
    @keyframes fadeInModal {
        from { opacity: 0; transform: translateY(-8px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection

@section('content')

    {{-- ========================================================================= --}}
    {{-- 1. VIEW MODE: DAFTAR PENGAJUAN PENUGASAN (Frame 07 & Frame 07.5) --}}
    {{-- ========================================================================= --}}
    @if ($viewMode === 'index')

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Penugasan Auditor</h2>
                <p>Kelola penugasan auditor untuk pemeriksaan pengajuan sertifikasi halal.</p>
            </div>
        </div>

        @if (session('error'))
            <div style="background-color: #FEF2F2; border: 1px solid #F87171; color: #991B1B; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 12px;">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div style="background-color: #EDF5EE; border: 1px solid #A7F3D0; color: #065F46; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 12px;">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div role="alert" style="background-color: #FEF2F2; border: 1px solid #F87171; color: #991B1B; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 12px;">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- 3 Stat Cards Top (Frame 07) -->
        <div class="stats-grid-3">
            <div class="stat-card-penugasan siap">
                <div class="stat-penugasan-title">Siap Ditugaskan</div>
                <div class="stat-penugasan-body">
                    <div class="stat-penugasan-number">{{ $statSiapDitugaskan }}</div>
                    <div class="stat-penugasan-sub">Pembayaran telah terverifikasi</div>
                </div>
            </div>

            <div class="stat-card-penugasan sudah">
                <div class="stat-penugasan-title">Sudah Ditugaskan</div>
                <div class="stat-penugasan-body">
                    <div class="stat-penugasan-number green">{{ $statSudahDitugaskan }}</div>
                    <div class="stat-penugasan-sub">Pengajuan memiliki auditor</div>
                </div>
            </div>

            <div class="stat-card-penugasan auditor">
                <div class="stat-penugasan-title">Jumlah Auditor</div>
                <div class="stat-penugasan-body">
                    <div class="stat-penugasan-number">{{ $statJumlahAuditor }}</div>
                    <div class="stat-penugasan-sub">{{ $statAuditorTersedia }} tersedia untuk penugasan baru</div>
                </div>
            </div>
        </div>

        <div class="card" style="padding: 20px; margin-bottom: 20px;">
            <div class="card-header-clean" style="padding: 0 0 12px; margin-bottom: 12px;">
                <div class="card-title-group">
                    <h3 style="font-size: 14px; font-weight: 600; color: #203B2E;">Daftar Auditor</h3>
                    <p style="font-size: 11px; color: #7B8B7F; margin-top: 3px;">Atur ketersediaan auditor untuk menerima penugasan baru.</p>
                </div>
                <span style="font-size: 11px; color: #6A7C70;">{{ $auditorList->count() }} auditor aktif</span>
            </div>
            @if ($auditorList->isEmpty())
                <div style="padding: 16px; border: 1px solid #E3EAE5; border-radius: 8px; color: #6A7C70; font-size: 12px;">
                    Belum ada auditor aktif yang disetujui.
                </div>
            @else
                <div class="table-container">
                    <table class="clean-table">
                        <thead>
                            <tr>
                                <th style="padding-left: 12px;">Auditor</th>
                                <th>Keahlian</th>
                                <th>Beban aktif</th>
                                <th>Status</th>
                                <th style="padding-right: 12px;">Ubah ketersediaan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($auditorList as $auditor)
                                @php $statusKetersediaan = $auditor->ketersediaan ?? 'Tersedia'; @endphp
                                <tr>
                                    <td style="padding-left: 12px;">
                                        <div style="font-size: 12px; font-weight: 600; color: #203B2E;">{{ $auditor->nama }}</div>
                                        <div style="font-size: 10px; color: #7B8B7F; margin-top: 3px;">
                                            {{ $auditor->kode_auditor ?? 'AUD-' . str_pad($auditor->id_user, 3, '0', STR_PAD_LEFT) }} · {{ $auditor->email }}
                                        </div>
                                    </td>
                                    <td style="font-size: 11px; color: #4A5B50;">{{ $auditor->keahlian ?: '-' }}</td>
                                    <td style="font-size: 11px; color: #4A5B50;">{{ $auditor->beban_tugas_aktif }}</td>
                                    <td>
                                        <span style="display: inline-block; padding: 3px 8px; border-radius: 5px; font-size: 10px; font-weight: 600; background: {{ $statusKetersediaan === 'Tersedia' ? '#EDF5EE' : '#FEF2F2' }}; color: {{ $statusKetersediaan === 'Tersedia' ? '#17603A' : '#991B1B' }};">
                                            {{ $statusKetersediaan }}
                                        </span>
                                    </td>
                                    <td style="padding-right: 12px;">
                                        <form action="{{ route('admin.penugasan.auditor.availability', $auditor->id_user) }}" method="POST" style="display: flex; align-items: center; gap: 8px; min-width: 220px;">
                                            @csrf
                                            @method('PUT')
                                            <select name="ketersediaan" aria-label="Status ketersediaan {{ $auditor->nama }}" style="min-height: 34px; border: 1px solid #D5DFD8; border-radius: 6px; padding: 5px 8px; font: inherit; font-size: 11px; color: #203B2E; background: #FFFFFF;">
                                                <option value="Tersedia" {{ $statusKetersediaan === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                                <option value="Tidak Tersedia" {{ $statusKetersediaan === 'Tidak Tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                                            </select>
                                            <button type="submit" class="btn-action-secondary" style="padding: 8px 10px; font-size: 10px;">Simpan</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Main Card: Daftar Pengajuan -->
        <div class="card" style="padding: 0; overflow: hidden;">
            <div class="card-header-clean" style="padding: 18px 20px 10px 20px; margin-bottom: 0;">
                <div class="card-title-group">
                    <h3 style="font-size: 14px; font-weight: 600; color: #203B2E;">Daftar Pengajuan</h3>
                </div>
                <div style="font-size: 10px; color: #7B8B7F;">
                    @if ($statusFilter === 'Siap Ditugaskan' && $pengajuanList->isEmpty())
                        0 pengajuan siap ditugaskan • Data contoh
                    @else
                        {{ $pengajuanList->total() }} pengajuan • Data contoh • {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}
                    @endif
                </div>
            </div>

            <!-- Filter & Search Bar -->
            <form action="{{ route('admin.penugasan') }}" method="GET" class="filter-bar">
                <div class="search-box">
                    <img src="{{ asset('images/icon-search.svg') }}" alt="Search" width="18" height="18">
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nomor pengajuan, pelaku usaha, atau nama auditor">
                </div>

                <select name="status_penugasan" class="filter-select" onchange="this.form.submit()">
                    <option value="" {{ empty($statusFilter) ? 'selected' : '' }}>Semua status penugasan</option>
                    <option value="Siap Ditugaskan" {{ ($statusFilter ?? '') === 'Siap Ditugaskan' ? 'selected' : '' }}>Siap Ditugaskan</option>
                    <option value="Ditugaskan" {{ ($statusFilter ?? '') === 'Ditugaskan' ? 'selected' : '' }}>Ditugaskan</option>
                    <option value="Tertunda" {{ ($statusFilter ?? '') === 'Tertunda' ? 'selected' : '' }}>Tertunda</option>
                </select>
            </form>

            <!-- Table / Empty State (Frame 07.5) -->
            @if ($pengajuanList->isEmpty())
                <div style="padding: 60px 20px 60px 20px; text-align: center;">
                    <div style="margin-bottom: 16px;">
                        <img src="{{ asset('images/icon-folder.svg') }}" alt="Empty" width="48" height="48" style="opacity: 0.35;">
                    </div>
                    <div style="font-size: 16px; font-weight: 600; color: #203B2E; margin-bottom: 6px;">
                        {{ ($statusFilter === 'Siap Ditugaskan') ? 'Belum Ada Pengajuan Siap Ditugaskan' : 'Tidak Ada Pengajuan Sesuai Filter' }}
                    </div>
                    <div style="font-size: 12px; color: #6A7C70; max-width: 480px; margin: 0 auto 24px auto; line-height: 1.5;">
                        Seluruh pengajuan dengan pembayaran Terverifikasi telah ditugaskan. Pengajuan baru akan tampil setelah pembayaran terverifikasi.
                    </div>
                    <a href="{{ route('admin.penugasan') }}" class="btn-action-primary" style="background-color: #103F35; color: #FFFFFF; padding: 10px 22px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block;">
                        Tampilkan Semua Pengajuan
                    </a>
                </div>

                <div class="pagination-bar">
                    <div class="pagination-summary">
                        <span>Menampilkan</span>
                        <strong>0</strong>
                        <span>dari</span>
                        <strong>0</strong>
                        <span>pengajuan</span>
                    </div>
                </div>

            @else
                <div class="table-container">
                    <table class="clean-table">
                        <thead>
                            <tr>
                                <th style="padding-left: 20px; width: 140px;">Nomor Pengajuan</th>
                                <th style="width: 210px;">Nama Pelaku Usaha</th>
                                <th style="width: 140px;">Produk</th>
                                <th style="width: 150px;">Status Pembayaran</th>
                                <th style="width: 170px;">Nama Auditor</th>
                                <th style="width: 150px;">Status Penugasan</th>
                                <th style="padding-right: 20px; width: 110px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengajuanList as $p)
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
                                    <td>
                                        @if ($p->status_pembayaran === 'Terverifikasi')
                                            <span class="status-pill pill-terverifikasi">
                                                <span class="status-dot"></span>
                                                <span>• Terverifikasi</span>
                                            </span>
                                        @else
                                            <span class="status-pill pill-belum-terverifikasi">
                                                <span class="status-dot"></span>
                                                <span>• Belum Terverifikasi</span>
                                            </span>
                                        @endif
                                    </td>
                                    <td style="font-size: 11px; color: #203B2E; font-weight: {{ !empty($p->nama_auditor) ? '600' : '400' }};">
                                        @if (!empty($p->nama_auditor))
                                            {{ $p->nama_auditor }}
                                            @if (($p->total_auditor ?? 1) > 1)
                                                <span style="font-size: 10px; font-weight: 600; padding: 2px 7px; border-radius: 4px; background-color: #EDF5EE; color: #103F35; margin-left: 4px; white-space: nowrap; display: inline-block;">
                                                    {{ $p->total_auditor }} auditor
                                                </span>
                                            @endif
                                        @else
                                            Belum dipilih
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $pillClass = match($p->status_penugasan_label) {
                                                'Ditugaskan' => 'pill-ditugaskan',
                                                'Siap Ditugaskan' => 'pill-siap-ditugaskan',
                                                default => 'pill-tertunda'
                                            };
                                        @endphp
                                        <span class="status-pill {{ $pillClass }}">
                                            <span class="status-dot"></span>
                                            <span>• {{ $p->status_penugasan_label }}</span>
                                        </span>
                                    </td>
                                    <td style="padding-right: 20px;">
                                        @if ($p->status_penugasan_label === 'Ditugaskan')
                                            <a href="{{ route('admin.penugasan.detail', $p->id_pengajuan) }}" class="btn-table-action">
                                                Lihat Detail
                                            </a>
                                        @elseif ($p->status_penugasan_label === 'Siap Ditugaskan')
                                            <a href="{{ route('admin.penugasan.show', $p->id_pengajuan) }}" class="btn-table-tugaskan">
                                                Tugaskan
                                            </a>
                                        @else
                                            <button type="button" class="btn-table-tugaskan" disabled title="Pembayaran belum terverifikasi">
                                                Tugaskan
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Bar -->
                <div class="pagination-bar">
                    <div class="pagination-summary">
                        <span>Menampilkan</span>
                        <strong>{{ number_format($pengajuanList->firstItem() ?? 0, 0, ',', '.') }}–{{ number_format($pengajuanList->lastItem() ?? 0, 0, ',', '.') }}</strong>
                        <span>dari</span>
                        <strong>{{ number_format($pengajuanList->total(), 0, ',', '.') }}</strong>
                        <span>pengajuan</span>
                    </div>

                    @if ($pengajuanList->hasPages())
                        @php
                            $currentPage = $pengajuanList->currentPage();
                            $lastPage = $pengajuanList->lastPage();
                            $visiblePages = collect([1, $currentPage - 1, $currentPage, $currentPage + 1, $lastPage])
                                ->filter(fn ($page) => $page >= 1 && $page <= $lastPage)
                                ->unique()
                                ->sort()
                                ->values();
                            $previousVisiblePage = null;
                        @endphp
                        <nav class="pagination-links" aria-label="Navigasi halaman pengajuan">
                            @if ($pengajuanList->onFirstPage())
                                <span class="page-btn disabled">Sebelumnya</span>
                            @else
                                <a href="{{ $pengajuanList->previousPageUrl() }}" class="page-btn">Sebelumnya</a>
                            @endif

                            @foreach ($visiblePages as $page)
                                @if ($previousVisiblePage !== null && $page > $previousVisiblePage + 1)
                                    <span class="page-btn disabled" aria-hidden="true">…</span>
                                @endif
                                @if ($page === $currentPage)
                                    <span class="page-btn active" aria-current="page">{{ $page }}</span>
                                @else
                                    <a href="{{ $pengajuanList->url($page) }}" class="page-btn" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                                @endif
                                @php $previousVisiblePage = $page; @endphp
                            @endforeach

                            @if ($pengajuanList->hasMorePages())
                                <a href="{{ $pengajuanList->nextPageUrl() }}" class="page-btn">Berikutnya</a>
                            @else
                                <span class="page-btn disabled">Berikutnya</span>
                            @endif
                        </nav>
                    @else
                        <nav class="pagination-links" aria-label="Navigasi halaman pengajuan">
                            <span class="page-btn active" aria-current="page">1</span>
                        </nav>
                    @endif
                </div>
            @endif
        </div>

        <!-- Bottom Notice Box (Frame 07) -->
        <div class="notice-box-bottom">
            Hanya pengajuan dengan pembayaran Terverifikasi yang dapat ditugaskan. Tombol Tugaskan nonaktif untuk pembayaran belum terverifikasi.
        </div>

    {{-- ========================================================================= --}}
    {{-- 2. VIEW MODE: DETAIL PENGAJUAN - SIAP DITUGASKAN (Frame 07.1) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'show')

        <!-- Breadcrumb -->
        <div class="breadcrumb-row">
            <a href="{{ route('admin.penugasan') }}">Penugasan Auditor</a>
            <span class="breadcrumb-separator">/</span>
            <span style="color: #203B2E; font-weight: 500;">{{ $pengajuan->nomor_pengajuan }}</span>
            <span class="breadcrumb-separator">/</span>
            <span>Detail Pengajuan</span>
        </div>

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Detail Pengajuan</h2>
                <p>Tinjau pengajuan dan pilih auditor yang sesuai untuk melakukan pemeriksaan.</p>
            </div>
            <div>
                <a href="{{ route('admin.penugasan') }}" class="btn-table-action" style="padding: 8px 16px; font-size: 12px;">
                    Kembali ke Daftar
                </a>
            </div>
        </div>

        @if (session('assignment_success'))
            <div role="status" style="background-color: #EDF5EE; border: 1px solid #A7F3D0; color: #065F46; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 12px;">
                {{ session('assignment_success') }}
            </div>
        @endif

        <!-- Status Banner (Light Green) -->
        <div style="background-color: #EDF5EE; border: 1px solid #A7F3D0; color: #065F46; padding: 14px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
            <div>
                <div style="font-weight: 700; font-size: 13px; color: #103F35;">Pengajuan siap ditugaskan</div>
                <div style="font-size: 12px; color: #2D6A4F; margin-top: 2px;">
                    Pembayaran telah Terverifikasi. Pengajuan dapat ditugaskan kepada auditor.
                </div>
            </div>
            <div>
                <span class="status-pill pill-siap-ditugaskan">
                    <span class="status-dot"></span>
                    <span>• Siap Ditugaskan</span>
                </span>
            </div>
        </div>

        <div class="detail-grid-container">
            <!-- Left Column: Informasi Pengajuan & Ketentuan Penugasan -->
            <div>
                <div class="card" style="padding: 24px;">
                    <h3 style="font-size: 15px; font-weight: 600; color: #203B2E; margin-bottom: 16px;">
                        Informasi Pengajuan
                    </h3>

                    <!-- Identity Box -->
                    <div style="background-color: #F8FAF9; border: 1px solid #E3EAE5; border-radius: 8px; padding: 16px 20px; margin-bottom: 24px;">
                        <div style="font-size: 12px; font-weight: 600; color: #103F35;">{{ $pengajuan->nomor_pengajuan }}</div>
                        <div style="font-size: 15px; font-weight: 600; color: #203B2E; margin-top: 2px;">{{ $pelaku->nama_usaha }}</div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px 24px;">
                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Produk</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">{{ $produk->nama_produk ?? '-' }}</div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Jenis pengajuan</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">{{ $pengajuan->jenis_pengajuan }}</div>
                        </div>

                        <div style="grid-column: span 2;">
                            <div style="font-size: 11px; color: #7B8B7F;">Alamat usaha</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">{{ $pelaku->alamat ?? '-' }}, {{ $pelaku->kota_provinsi ?? '-' }}</div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Penanggung jawab</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">{{ $pelaku->nama_penanggung_jawab }}</div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Nomor telepon</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">{{ $pelaku->no_telepon ?? '-' }}</div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Status pembayaran</div>
                            <div style="font-size: 12px; font-weight: 600; color: #103F35; margin-top: 3px;">
                                Terverifikasi • Rp{{ number_format($pembayaran->nominal_pembayaran ?? $pembayaran->nominal_tagihan, 0, ',', '.') }}
                            </div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Tanggal verifikasi pembayaran</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">
                                {{ $pembayaran->tanggal_verifikasi ? \Carbon\Carbon::parse($pembayaran->tanggal_verifikasi)->isoFormat('D MMM Y, HH.mm') . ' WIB' : '20 Nov 2026, 14.35 WIB' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card" style="padding: 20px 24px; margin-top: 20px;">
                    <h3 style="font-size: 14px; font-weight: 600; color: #203B2E; margin-bottom: 6px;">Ketentuan Penugasan</h3>
                    <p style="font-size: 11px; color: #6A7C70; line-height: 1.5; margin: 0;">
                        Hanya pengajuan dengan pembayaran Terverifikasi yang dapat ditugaskan. Pastikan keahlian dan ketersediaan auditor sesuai kebutuhan pemeriksaan.
                    </p>
                </div>
            </div>

            <!-- Right Column: Kesiapan Penugasan -->
            <div>
                <div class="card" style="padding: 24px;">
                    <div style="margin-bottom: 18px;">
                        <h3 style="font-size: 15px; font-weight: 600; color: #203B2E;">Kesiapan Penugasan</h3>
                        <p style="font-size: 11px; color: #6A7C70; margin-top: 2px;">Tinjau status sebelum memilih auditor.</p>
                    </div>

                    <!-- Green Pill Box: Pembayaran Terverifikasi -->
                    <div style="background-color: #EDF5EE; border: 1px solid #C2E2CC; border-radius: 8px; padding: 14px 18px; margin-bottom: 22px;">
                        <div style="font-size: 13px; font-weight: 600; color: #103F35; display: flex; align-items: center; gap: 6px;">
                            <span>✓</span> Pembayaran Terverifikasi
                        </div>
                        <div style="font-size: 11px; color: #2D6A4F; margin-top: 2px;">
                            Pengajuan memenuhi syarat untuk ditugaskan.
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 24px;">
                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Status penugasan</div>
                            <div style="font-size: 13px; font-weight: 600; color: #203B2E; margin-top: 3px;">Siap Ditugaskan</div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Auditor</div>
                            <div style="font-size: 13px; font-weight: 500; color: #6A7C70; margin-top: 3px;">Belum dipilih</div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Tanggal penugasan</div>
                            <div style="font-size: 13px; font-weight: 500; color: #6A7C70; margin-top: 3px;">Belum ditugaskan</div>
                        </div>
                    </div>

                    <div style="border-top: 1px solid #EDF1EA; padding-top: 18px; margin-bottom: 24px;">
                        <div style="font-size: 12px; font-weight: 600; color: #203B2E; margin-bottom: 4px;">Langkah selanjutnya</div>
                        <div style="font-size: 11px; color: #6A7C70; line-height: 1.5;">
                            Pilih auditor berdasarkan keahlian dan beban tugas. Konfirmasi penugasan untuk mengirim notifikasi kepada auditor.
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; justify-content: flex-end; gap: 12px;">
                        <a href="{{ route('admin.penugasan') }}" class="btn-table-action" style="padding: 10px 22px; font-size: 12px;">
                            Kembali
                        </a>

                        <a href="{{ route('admin.penugasan.choose', $pengajuan->id_pengajuan) }}" class="btn-action-primary" style="background-color: #103F35; color: #FFFFFF; padding: 10px 24px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block;">
                            Pilih Auditor
                        </a>
                    </div>
                </div>
            </div>
        </div>

    {{-- ========================================================================= --}}
    {{-- 3. VIEW MODE: PILIH AUDITOR (Frame 07.2 & Modal 07.3) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'choose')

        <!-- Breadcrumb -->
        <div class="breadcrumb-row">
            <a href="{{ route('admin.penugasan') }}">Penugasan Auditor</a>
            <span class="breadcrumb-separator">/</span>
            <a href="{{ route('admin.penugasan.show', $pengajuan->id_pengajuan) }}">{{ $pengajuan->nomor_pengajuan }}</a>
            <span class="breadcrumb-separator">/</span>
            <span>Pilih Auditor</span>
        </div>

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Pilih Auditor</h2>
                <p>Tinjau pengajuan dan pilih auditor yang sesuai untuk melakukan pemeriksaan.</p>
            </div>
            <div>
                <a href="{{ route('admin.penugasan') }}" class="btn-table-action" style="padding: 8px 16px; font-size: 12px;">
                    Kembali ke Daftar
                </a>
            </div>
        </div>

        @if (session('error'))
            <div style="background-color: #FEF2F2; border: 1px solid #F87171; color: #991B1B; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 12px;">
                {{ session('error') }}
            </div>
        @endif

        <!-- Status Banner -->
        <div style="background-color: #EDF5EE; border: 1px solid #A7F3D0; color: #065F46; padding: 14px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
            <div>
                <div style="font-weight: 700; font-size: 13px; color: #103F35;">Pengajuan siap ditugaskan</div>
                <div style="font-size: 12px; color: #2D6A4F; margin-top: 2px;">
                    Pembayaran telah Terverifikasi. Pengajuan dapat ditugaskan kepada auditor.
                </div>
            </div>
            <div>
                <span class="status-pill pill-siap-ditugaskan">
                    <span class="status-dot"></span>
                    <span>• Siap Ditugaskan</span>
                </span>
            </div>
        </div>

        <div class="detail-grid-container">
            <!-- Left Column: Informasi Pengajuan & Ketentuan Penugasan -->
            <div>
                <div class="card" style="padding: 24px;">
                    <h3 style="font-size: 15px; font-weight: 600; color: #203B2E; margin-bottom: 16px;">
                        Informasi Pengajuan
                    </h3>

                    <div style="background-color: #F8FAF9; border: 1px solid #E3EAE5; border-radius: 8px; padding: 16px 20px; margin-bottom: 24px;">
                        <div style="font-size: 12px; font-weight: 600; color: #103F35;">{{ $pengajuan->nomor_pengajuan }}</div>
                        <div style="font-size: 15px; font-weight: 600; color: #203B2E; margin-top: 2px;">{{ $pelaku->nama_usaha }}</div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px 24px;">
                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Produk</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">{{ $produk->nama_produk ?? '-' }}</div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Jenis pengajuan</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">{{ $pengajuan->jenis_pengajuan }}</div>
                        </div>

                        <div style="grid-column: span 2;">
                            <div style="font-size: 11px; color: #7B8B7F;">Alamat usaha</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">{{ $pelaku->alamat ?? '-' }}, {{ $pelaku->kota_provinsi ?? '-' }}</div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Penanggung jawab</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">{{ $pelaku->nama_penanggung_jawab }}</div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Nomor telepon</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">{{ $pelaku->no_telepon ?? '-' }}</div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Status pembayaran</div>
                            <div style="font-size: 12px; font-weight: 600; color: #103F35; margin-top: 3px;">
                                Terverifikasi • Rp{{ number_format($pembayaran->nominal_pembayaran ?? $pembayaran->nominal_tagihan, 0, ',', '.') }}
                            </div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Tanggal verifikasi pembayaran</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">
                                {{ $pembayaran->tanggal_verifikasi ? \Carbon\Carbon::parse($pembayaran->tanggal_verifikasi)->isoFormat('D MMM Y, HH.mm') . ' WIB' : '20 Nov 2026, 14.35 WIB' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card" style="padding: 20px 24px; margin-top: 20px;">
                    <h3 style="font-size: 14px; font-weight: 600; color: #203B2E; margin-bottom: 6px;">Ketentuan Penugasan</h3>
                    <p style="font-size: 11px; color: #6A7C70; line-height: 1.5; margin: 0;">
                        Hanya pengajuan dengan pembayaran Terverifikasi yang dapat ditugaskan. Pastikan keahlian dan ketersediaan auditor sesuai kebutuhan pemeriksaan.
                    </p>
                </div>
            </div>

            <!-- Right Column: Form Pilih Auditor -->
            <div>
                <div class="card" style="padding: 24px;">
                    <div style="margin-bottom: 18px; display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                        <div>
                            <h3 style="font-size: 15px; font-weight: 600; color: #203B2E;">Pilih Auditor</h3>
                            <p style="font-size: 11px; color: #6A7C70; margin-top: 2px;">
                                Pilih satu atau lebih auditor yang sesuai untuk pengajuan ini.
                                @if (($assignedAuditorCount ?? 0) > 0)
                                    {{ $assignedAuditorCount }} auditor sudah ditugaskan; pilih auditor tambahan.
                                @endif
                            </p>
                        </div>
                        <span id="selected_counter_badge" style="background-color: #EDF5EE; color: #103F35; font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 6px;">
                            {{ $availableAuditorCount === 0 ? '0 auditor dipilih' : '1 auditor dipilih' }}
                        </span>
                    </div>

                    <form id="form_simpan_penugasan" action="{{ route('admin.penugasan.store', $pengajuan->id_pengajuan) }}" method="POST">
                        @csrf

                        <!-- Petunjuk Pemilihan Multi-Auditor -->
                        <div style="margin-bottom: 10px; display: flex; align-items: center; justify-content: space-between;">
                            <label style="font-size: 11px; font-weight: 600; color: #203B2E;">
                                Daftar Auditor *
                            </label>
                            <span style="font-size: 11px; color: #7B8B7F;">{{ $availableAuditorCount }} tersedia • Centang satu atau lebih</span>
                        </div>

                        <!-- Daftar Auditor Checkbox List -->
                        <div style="display: flex; flex-direction: column; gap: 10px; max-height: 380px; overflow-y: auto; padding-right: 4px; margin-bottom: 20px;">
                            @if ($availableAuditorCount === 0)
                                <div style="padding: 12px 14px; border: 1px solid #FDE68A; background: #FFFBEB; border-radius: 8px; color: #92400E; font-size: 11px;">
                                    Belum ada auditor berstatus Tersedia. Ubah statusnya pada bagian Daftar Auditor di halaman Penugasan Auditor.
                                </div>
                            @endif
                            @forelse ($auditors as $aud)
                                @php
                                    $isAvailable = ($aud->ketersediaan ?? 'Tersedia') === 'Tersedia';
                                    $isSelected = $isAvailable && (
                                        (is_array(old('id_auditor')) && in_array($aud->id_user, old('id_auditor')))
                                        || (!old('id_auditor') && $loop->first)
                                    );
                                @endphp
                                <label class="auditor-select-item" id="auditor_item_{{ $aud->id_user }}" style="display: flex; align-items: flex-start; gap: 12px; padding: 12px 14px; border: 1.5px solid {{ $isSelected ? '#103F35' : '#E3EAE5' }}; background-color: {{ $isSelected ? '#F8FCF9' : '#FFFFFF' }}; border-radius: 8px; cursor: {{ $isAvailable ? 'pointer' : 'not-allowed' }}; opacity: {{ $isAvailable ? '1' : '0.72' }}; transition: all 0.15s ease;">
                                    <input type="checkbox" name="id_auditor[]" value="{{ $aud->id_user }}"
                                        class="auditor-checkbox"
                                        data-id="{{ $aud->id_user }}"
                                        data-nama="{{ $aud->nama }}"
                                        data-kode="{{ $aud->kode_auditor ?? 'AUD-' . str_pad($aud->id_user, 3, '0', STR_PAD_LEFT) }}"
                                        data-keahlian="{{ $aud->keahlian ?? '-' }}"
                                        data-ketersediaan="{{ $aud->ketersediaan ?? 'Tersedia' }}"
                                        data-email="{{ $aud->email }}"
                                        data-beban="{{ $aud->beban_tugas_aktif ?? 0 }}"
                                        onchange="handleAuditorCheck(this)"
                                        style="margin-top: 3px; width: 16px; height: 16px; accent-color: #103F35; cursor: pointer;"
                                        {{ !$isAvailable ? 'disabled' : '' }}
                                        {{ $isSelected ? 'checked' : '' }}>
                                    
                                    <div style="flex: 1;">
                                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                                            <span style="font-size: 13px; font-weight: 700; color: #203B2E;">{{ $aud->nama }}</span>
                                            <span style="font-size: 10px; font-weight: 600; padding: 2px 7px; border-radius: 4px; background-color: {{ $isAvailable ? '#EDF5EE' : '#FEF2F2' }}; color: {{ $isAvailable ? '#103F35' : '#991B1B' }};">
                                                {{ $isAvailable ? 'Tersedia' : 'Tidak Tersedia' }}
                                            </span>
                                        </div>

                                        <div style="display: flex; align-items: center; gap: 8px; font-size: 11px; color: #6A7C70; margin-top: 4px; flex-wrap: wrap;">
                                            <span><strong>ID:</strong> {{ $aud->kode_auditor ?? 'AUD-' . str_pad($aud->id_user, 3, '0', STR_PAD_LEFT) }}</span>
                                            <span>•</span>
                                            <span><strong>Keahlian:</strong> {{ $aud->keahlian ?? '-' }}</span>
                                            <span>•</span>
                                            <span><strong>Beban:</strong> {{ $aud->beban_tugas_aktif ?? 0 }} aktif</span>
                                        </div>

                                        <div style="font-size: 11px; color: #7B8B7F; margin-top: 3px;">
                                            {{ $aud->email }}
                                        </div>
                                    </div>
                                </label>
                            @empty
                                <div style="padding: 14px; border: 1px solid #E3EAE5; border-radius: 8px; color: #6A7C70; font-size: 12px;">
                                    Tidak ada auditor aktif yang tersedia untuk ditambahkan ke pengajuan ini.
                                </div>
                            @endforelse
                        </div>

                        <!-- Card Ringkasan Profil Auditor yang Dipilih -->
                        <div id="box_profil_auditor" style="background-color: #F8FAF9; border: 1px solid #E3EAE5; border-radius: 8px; padding: 16px 18px; margin-bottom: 22px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                                <div style="font-size: 11px; font-weight: 600; color: #7B8B7F;">Auditor yang Dipilih</div>
                                <span id="summary_count_text" style="font-size: 11px; font-weight: 600; color: #103F35;">{{ $availableAuditorCount === 0 ? '0 auditor' : '1 auditor' }}</span>
                            </div>
                            <div id="selected_auditors_chips" style="display: flex; flex-direction: column; gap: 8px;">
                                <!-- Rendered dynamically by JavaScript -->
                            </div>
                        </div>

                        <!-- Catatan Penugasan -->
                        <div style="margin-bottom: 24px;">
                            <label style="display: block; font-size: 11px; font-weight: 600; color: #203B2E; margin-bottom: 6px;">
                                Catatan Penugasan
                            </label>

                            <textarea id="catatan_penugasan" name="catatan_penugasan" rows="3" style="width: 100%; border: 1px solid #D5DFD8; border-radius: 7px; padding: 10px 14px; font-family: inherit; font-size: 12px; color: #203B2E; outline: none; resize: vertical;" placeholder="Tulis catatan atau instruksi penugasan untuk auditor...">{{ old('catatan_penugasan', 'Mohon lakukan pemeriksaan produk ' . strtolower($produk->nama_produk ?? 'produk') . ' sesuai prosedur sertifikasi halal.') }}</textarea>
                        </div>

                        <!-- Form Buttons -->
                        <div style="display: flex; align-items: center; justify-content: flex-end; gap: 12px; padding-top: 18px; border-top: 1px solid #EDF1EA;">
                            <a href="{{ route('admin.penugasan.show', $pengajuan->id_pengajuan) }}" class="btn-table-action" style="padding: 10px 22px; font-size: 12px;">
                                Batal
                            </a>

                            <button type="button" class="btn-action-primary" style="background-color: #103F35; color: #FFFFFF; padding: 10px 24px; border-radius: 6px; font-size: 12px; font-weight: 600; border: none; cursor: pointer;" onclick="openConfirmModal()" {{ $availableAuditorCount === 0 ? 'disabled' : '' }}>
                                {{ ($assignedAuditorCount ?? 0) > 0 ? 'Tambah Auditor' : 'Simpan Penugasan' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL KONFIRMASI PENUGASAN (Frame 07.3) -->
        <div id="modal_konfirmasi" class="modal-backdrop">
            <div class="modal-card-box">
                <h3 style="font-size: 18px; font-weight: 700; color: #203B2E; margin-bottom: 6px;">
                    Konfirmasi Penugasan
                </h3>
                <p style="font-size: 12px; color: #6A7C70; margin-bottom: 20px; line-height: 1.5;">
                    Pastikan auditor dan pengajuan berikut sudah sesuai sebelum menyimpan penugasan.
                </p>

                <div style="background-color: #F8FAF9; border: 1px solid #E3EAE5; border-radius: 8px; padding: 16px 18px; margin-bottom: 18px; display: flex; flex-direction: column; gap: 12px;">
                    <div>
                        <div style="font-size: 11px; color: #7B8B7F;">Nomor pengajuan</div>
                        <div style="font-size: 13px; font-weight: 600; color: #203B2E; margin-top: 2px;">{{ $pengajuan->nomor_pengajuan }}</div>
                    </div>

                    <div>
                        <div style="font-size: 11px; color: #7B8B7F;">Pelaku usaha</div>
                        <div style="font-size: 13px; font-weight: 600; color: #203B2E; margin-top: 2px;">{{ $pelaku->nama_usaha }}</div>
                    </div>

                    <div>
                        <div style="font-size: 11px; color: #7B8B7F;">Auditor yang dipilih</div>
                        <div id="modal_auditor_name" style="font-size: 13px; font-weight: 700; color: #103F35; margin-top: 4px; display: flex; flex-direction: column; gap: 4px;">
                            {{ $auditors->first()->nama ?? 'Dr. Ahmad Fauzi, M.Si.' }} • {{ $auditors->first()->kode_auditor ?? 'AUD-001' }}
                        </div>
                    </div>
                </div>

                <div style="font-size: 11px; color: #7B8B7F; line-height: 1.5; margin-bottom: 24px;">
                    Pembayaran Terverifikasi. Setelah disimpan, status berubah menjadi Ditugaskan dan notifikasi dikirim kepada masing-masing auditor terpilih.
                </div>

                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 12px;">
                    <button type="button" class="btn-table-action" style="padding: 10px 20px; font-size: 12px;" onclick="closeConfirmModal()">
                        Batal
                    </button>

                    <button type="button" class="btn-action-primary" style="background-color: #103F35; color: #FFFFFF; padding: 10px 24px; border-radius: 6px; font-size: 12px; font-weight: 600; border: none; cursor: pointer;" onclick="submitPenugasanForm()">
                        {{ ($assignedAuditorCount ?? 0) > 0 ? 'Ya, Tambahkan Auditor' : 'Ya, Tugaskan Auditor' }}
                    </button>
                </div>
            </div>
        </div>

    {{-- ========================================================================= --}}
    {{-- 4. VIEW MODE: DETAIL PENUGASAN (Frame 07.4 & Frame 07.6) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'detail')

        @php
            $isNotifWarning = session('notif_warning') || (!empty($latestNotif) && $latestNotif->status_pengiriman === 'Gagal');
            $isSuccess = session('action_status') === 'saved' && !$isNotifWarning;
        @endphp

        <!-- Breadcrumb -->
        <div class="breadcrumb-row">
            <a href="{{ route('admin.penugasan') }}">Penugasan Auditor</a>
            <span class="breadcrumb-separator">/</span>
            <span style="color: #203B2E; font-weight: 500;">{{ $pengajuan->nomor_pengajuan }}</span>
            <span class="breadcrumb-separator">/</span>
            <span>Detail Penugasan</span>
        </div>

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Detail Penugasan</h2>
                <p>Rincian penugasan auditor untuk pemeriksaan pengajuan sertifikasi halal.</p>
            </div>
            <div>
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ route('admin.penugasan.choose', $pengajuan->id_pengajuan) }}" class="btn-action-primary" style="background-color: #103F35; color: #FFFFFF; padding: 8px 16px; border-radius: 6px; font-size: 12px; font-weight: 600; display: inline-block;">
                        Tambah Auditor
                    </a>
                    <a href="{{ route('admin.penugasan') }}" class="btn-table-action" style="padding: 8px 16px; font-size: 12px;">
                        Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

        @if (session('assignment_success'))
            <div role="status" style="background-color: #EDF5EE; border: 1px solid #A7F3D0; color: #065F46; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 12px;">
                {{ session('assignment_success') }}
            </div>
        @endif
        @if (session('error') || $errors->any())
            <div role="alert" style="background-color: #FEF2F2; border: 1px solid #F87171; color: #991B1B; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 12px;">
                {{ session('error') ?? $errors->first() }}
            </div>
        @endif

        <!-- Status Banner -->
        @if ($isNotifWarning)
            <!-- Frame 07.6: Penugasan tersimpan, notifikasi gagal -->
            <div style="background-color: #FAF2DE; border: 1px solid #F5E6BF; color: #89661E; padding: 14px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <div style="font-weight: 700; font-size: 13px; color: #89661E;">Penugasan tersimpan, notifikasi gagal</div>
                    <div style="font-size: 12px; color: #A68032; margin-top: 2px;">
                        {{ session('notif_warning') ?? 'Notifikasi belum terkirim kepada auditor. Penugasan tetap aktif; silakan kirim ulang.' }}
                    </div>
                </div>
                <div>
                    <span class="status-pill pill-ditugaskan">
                        <span class="status-dot"></span>
                        <span>• Ditugaskan</span>
                    </span>
                </div>
            </div>

        @elseif ($isSuccess)
            <!-- Frame 07.4: Penugasan berhasil disimpan -->
            <div style="background-color: #EDF5EE; border: 1px solid #A7F3D0; color: #065F46; padding: 14px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <div style="font-weight: 700; font-size: 13px; color: #103F35;">Penugasan berhasil disimpan</div>
                    <div style="font-size: 12px; color: #2D6A4F; margin-top: 2px;">
                        Auditor telah ditetapkan. Notifikasi penugasan berhasil dikirim.
                    </div>
                </div>
                <div>
                    <span class="status-pill pill-ditugaskan">
                        <span class="status-dot"></span>
                        <span>• Ditugaskan</span>
                    </span>
                </div>
            </div>

        @else
            <!-- Normal status banner -->
            <div style="background-color: #EDF5EE; border: 1px solid #A7F3D0; color: #065F46; padding: 14px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <div style="font-weight: 700; font-size: 13px; color: #103F35;">Pengajuan telah ditugaskan</div>
                    <div style="font-size: 12px; color: #2D6A4F; margin-top: 2px;">
                        Auditor telah ditetapkan untuk pemeriksaan pengajuan ini.
                    </div>
                </div>
                <div>
                    <span class="status-pill pill-ditugaskan">
                        <span class="status-dot"></span>
                        <span>• Ditugaskan</span>
                    </span>
                </div>
            </div>
        @endif

        <div class="detail-grid-container">
            <!-- Left Column: Informasi Pengajuan & Informasi Penugasan -->
            <div>
                <div class="card" style="padding: 24px;">
                    <h3 style="font-size: 15px; font-weight: 600; color: #203B2E; margin-bottom: 16px;">
                        Informasi Pengajuan
                    </h3>

                    <div style="background-color: #F8FAF9; border: 1px solid #E3EAE5; border-radius: 8px; padding: 16px 20px; margin-bottom: 24px;">
                        <div style="font-size: 12px; font-weight: 600; color: #103F35;">{{ $pengajuan->nomor_pengajuan }}</div>
                        <div style="font-size: 15px; font-weight: 600; color: #203B2E; margin-top: 2px;">{{ $pelaku->nama_usaha }}</div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px 24px;">
                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Produk</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">{{ $produk->nama_produk ?? '-' }}</div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Jenis pengajuan</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">{{ $pengajuan->jenis_pengajuan }}</div>
                        </div>

                        <div style="grid-column: span 2;">
                            <div style="font-size: 11px; color: #7B8B7F;">Alamat usaha</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">{{ $pelaku->alamat ?? '-' }}, {{ $pelaku->kota_provinsi ?? '-' }}</div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Penanggung jawab</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">{{ $pelaku->nama_penanggung_jawab }}</div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Nomor telepon</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">{{ $pelaku->no_telepon ?? '-' }}</div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Status pembayaran</div>
                            <div style="font-size: 12px; font-weight: 600; color: #103F35; margin-top: 3px;">
                                Terverifikasi • Rp{{ number_format($pembayaran->nominal_pembayaran ?? $pembayaran->nominal_tagihan, 0, ',', '.') }}
                            </div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Tanggal verifikasi pembayaran</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">
                                {{ $pembayaran->tanggal_verifikasi ? \Carbon\Carbon::parse($pembayaran->tanggal_verifikasi)->isoFormat('D MMM Y, HH.mm') . ' WIB' : '20 Nov 2026, 14.35 WIB' }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informasi Penugasan -->
                <div class="card" style="padding: 20px 24px; margin-top: 20px;">
                    <h3 style="font-size: 14px; font-weight: 600; color: #203B2E; margin-bottom: 14px;">Informasi Penugasan</h3>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Tanggal penugasan</div>
                            <div style="font-size: 12px; font-weight: 600; color: #203B2E; margin-top: 3px;">
                                {{ $penugasan->tanggal_penugasan ? \Carbon\Carbon::parse($penugasan->tanggal_penugasan)->isoFormat('D MMM Y, HH.mm') . ' WIB' : '20 Nov 2026, 15.00 WIB' }}
                            </div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Ditugaskan oleh</div>
                            <div style="font-size: 12px; font-weight: 600; color: #203B2E; margin-top: 3px;">
                                {{ $adminUser->nama ?? Auth::user()->nama }} • Admin LPH
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Auditor yang Ditugaskan & Notifikasi Status -->
            <div>
                <div class="card" style="padding: 24px;">
                    <div style="margin-bottom: 18px;">
                        <h3 style="font-size: 15px; font-weight: 600; color: #203B2E;">Auditor yang Ditugaskan</h3>
                        <p style="font-size: 11px; color: #6A7C70; margin-top: 2px;">Status penugasan: Ditugaskan</p>
                    </div>

                    <!-- Profil Box Auditor yang Ditugaskan -->
                    <div style="display: flex; flex-direction: column; gap: 14px; margin-bottom: 22px;">
                        @foreach ($penugasanList ?? [$penugasan] as $tugasItem)
                            @php
                                $auditorsAssignedElsewhere = $penugasanList
                                    ->where('id_penugasan', '!=', $tugasItem->id_penugasan)
                                    ->pluck('id_auditor_user')
                                    ->map(fn ($auditorId) => (int) $auditorId)
                                    ->all();
                                $canManageAssignment = $tugasItem->status_penugasan === 'Ditugaskan' && !$tugasItem->has_audit_activity;
                            @endphp
                            <div style="background-color: #F8FAF9; border: 1px solid #E3EAE5; border-radius: 8px; padding: 16px 18px;">
                                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 12px;">
                                    <div style="font-size: 14px; font-weight: 700; color: #203B2E;">
                                        {{ $tugasItem->nama_auditor ?? $tugasItem->nama ?? $auditorUser->nama }}
                                    </div>
                                    @if(isset($penugasanList) && $penugasanList->count() > 1)
                                        <span style="font-size: 10px; font-weight: 600; padding: 2px 8px; border-radius: 4px; background-color: #EDF5EE; color: #103F35;">
                                            Auditor {{ $loop->iteration }}
                                        </span>
                                    @else
                                        <span style="font-size: 10px; font-weight: 600; padding: 2px 8px; border-radius: 4px; background-color: #EDF5EE; color: #103F35;">
                                            Auditor Utama
                                        </span>
                                    @endif
                                </div>

                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px 14px; margin-bottom: 10px;">
                                    <div>
                                        <div style="font-size: 10px; color: #7B8B7F;">ID auditor</div>
                                        <div style="font-size: 12px; font-weight: 600; color: #203B2E; margin-top: 2px;">
                                            {{ $tugasItem->kode_auditor ?? 'AUD-' . str_pad($tugasItem->id_auditor_user ?? $tugasItem->id_auditor, 3, '0', STR_PAD_LEFT) }}
                                        </div>
                                    </div>
                                    <div>
                                        <div style="font-size: 10px; color: #7B8B7F;">Status auditor</div>
                                        <div style="font-size: 12px; font-weight: 600; color: #203B2E; margin-top: 2px;">
                                            {{ $tugasItem->ketersediaan ?? 'Tersedia' }}
                                        </div>
                                    </div>
                                    <div>
                                        <div style="font-size: 10px; color: #7B8B7F;">Keahlian</div>
                                        <div style="font-size: 12px; font-weight: 600; color: #203B2E; margin-top: 2px;">
                                            {{ $tugasItem->keahlian ?? 'Teknologi pangan' }}
                                        </div>
                                    </div>
                                    <div>
                                        <div style="font-size: 10px; color: #7B8B7F;">Beban tugas aktif</div>
                                        <div style="font-size: 12px; font-weight: 600; color: #203B2E; margin-top: 2px;">
                                            {{ $tugasItem->beban_tugas_aktif ?? 0 }} pengajuan
                                        </div>
                                    </div>
                                </div>

                                <div style="font-size: 11px; color: #6A7C70; border-top: 1px solid #EDF1EA; padding-top: 8px;">
                                    {{ $tugasItem->email_auditor ?? $tugasItem->email ?? $auditorUser->email }}
                                </div>

                                @if ($canManageAssignment)
                                    <div style="display: flex; align-items: flex-end; gap: 10px; flex-wrap: wrap; margin-top: 14px;">
                                        <form action="{{ route('admin.penugasan.auditor.update', [$pengajuan->id_pengajuan, $tugasItem->id_penugasan]) }}" method="POST" style="display: flex; align-items: flex-end; gap: 8px; flex: 1; min-width: 230px; margin: 0;">
                                            @csrf
                                            @method('PUT')
                                            <div style="flex: 1;">
                                                <label for="auditor_{{ $tugasItem->id_penugasan }}" style="display: block; font-size: 10px; font-weight: 600; color: #6A7C70; margin-bottom: 4px;">Ganti auditor</label>
                                                <select id="auditor_{{ $tugasItem->id_penugasan }}" name="id_auditor" required style="width: 100%; min-height: 36px; border: 1px solid #D5DFD8; border-radius: 6px; padding: 6px 8px; font: inherit; font-size: 11px; color: #203B2E; background: #FFFFFF;">
                                                    @foreach ($auditorOptions as $auditorOption)
                                                        @if ((int) $auditorOption->id_user === (int) $tugasItem->id_auditor_user || ($auditorOption->status_aktif && $auditorOption->status_verifikasi === 'Disetujui' && ($auditorOption->ketersediaan ?? 'Tersedia') === 'Tersedia' && !in_array((int) $auditorOption->id_user, $auditorsAssignedElsewhere, true)))
                                                            <option value="{{ $auditorOption->id_user }}" {{ (int) $auditorOption->id_user === (int) $tugasItem->id_auditor_user ? 'selected' : '' }}>
                                                                {{ $auditorOption->nama }}{{ (int) $auditorOption->id_user === (int) $tugasItem->id_auditor_user ? ' (saat ini)' : '' }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                            <button type="submit" class="btn-action-secondary" style="padding: 9px 12px; font-size: 11px; border: 0; cursor: pointer;">Simpan</button>
                                        </form>

                                        <form action="{{ route('admin.penugasan.auditor.delete', [$pengajuan->id_pengajuan, $tugasItem->id_penugasan]) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Hapus penugasan auditor ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="padding: 9px 12px; border: 1px solid #FECACA; border-radius: 6px; background: #FEF2F2; color: #B91C1C; font: inherit; font-size: 11px; font-weight: 600; cursor: pointer;">Hapus Auditor</button>
                                        </form>
                                    </div>
                                @else
                                    <div style="margin-top: 12px; color: #89661E; font-size: 11px;">
                                        Penugasan tidak dapat diubah karena pemeriksaan sudah dimulai atau selesai.
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <!-- Catatan Penugasan -->
                    <div style="margin-bottom: 22px;">
                        <div style="font-size: 11px; font-weight: 600; color: #203B2E; margin-bottom: 4px;">Catatan Penugasan</div>
                        <div style="font-size: 12px; color: #4A5B50; line-height: 1.5;">
                            {{ $penugasan->catatan_penugasan ?? 'Mohon lakukan pemeriksaan produk ' . strtolower($produk->nama_produk ?? 'produk') . ' sesuai prosedur sertifikasi halal.' }}
                        </div>
                    </div>

                    <!-- Box Notifikasi -->
                    @if ($isNotifWarning)
                        <!-- Frame 07.6: Notifikasi Gagal Terkirim -->
                        <div style="background-color: #FAF2DE; border: 1px solid #F5E6BF; border-radius: 8px; padding: 14px 18px; margin-bottom: 24px;">
                            <div style="font-size: 12px; font-weight: 700; color: #89661E;">Notifikasi gagal terkirim</div>
                            <div style="font-size: 11px; color: #A68032; margin-top: 3px;">
                                Pengiriman notifikasi gagal. Kirim ulang tanpa membuat penugasan baru.
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; justify-content: flex-end; gap: 12px;">
                            <a href="{{ route('admin.penugasan') }}" class="btn-table-action" style="padding: 10px 22px; font-size: 12px;">
                                Lihat Daftar
                            </a>

                            <form action="{{ route('admin.penugasan.notifikasi.ulang', $penugasan->id_penugasan) }}" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit" class="btn-action-primary" style="background-color: #103F35; color: #FFFFFF; padding: 10px 24px; border-radius: 6px; font-size: 12px; font-weight: 600; border: none; cursor: pointer;">
                                    Kirim Ulang Notifikasi
                                </button>
                            </form>
                        </div>

                    @else
                        <!-- Frame 07.4: Notifikasi Berhasil Dikirim -->
                        <div style="background-color: #EDF5EE; border: 1px solid #C2E2CC; border-radius: 8px; padding: 14px 18px; margin-bottom: 24px;">
                            <div style="font-size: 12px; font-weight: 700; color: #103F35;">Notifikasi berhasil dikirim</div>
                            <div style="font-size: 11px; color: #2D6A4F; margin-top: 3px;">
                                Dikirim ke {{ $auditorUser->email }}<br>
                                {{ $latestNotif && $latestNotif->waktu_dikirim ? \Carbon\Carbon::parse($latestNotif->waktu_dikirim)->isoFormat('D MMMM Y, HH.mm') . ' WIB' : \Carbon\Carbon::now()->isoFormat('D MMMM Y, HH.mm') . ' WIB' }}
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; justify-content: flex-end;">
                            <a href="{{ route('admin.penugasan') }}" class="btn-action-primary" style="background-color: #103F35; color: #FFFFFF; padding: 10px 24px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block;">
                                Kembali ke Daftar
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    @endif

@endsection

@section('extra-js')
<script>
    function handleAuditorCheck(checkbox) {
        const card = document.getElementById('auditor_item_' + checkbox.value);
        if (card) {
            if (checkbox.checked) {
                card.style.borderColor = '#103F35';
                card.style.backgroundColor = '#F8FCF9';
            } else {
                card.style.borderColor = '#E3EAE5';
                card.style.backgroundColor = '#FFFFFF';
            }
        }
        updateSelectedAuditorsSummary();
    }

    function updateSelectedAuditorsSummary() {
        const checkedBoxes = document.querySelectorAll('.auditor-checkbox:checked');
        const count = checkedBoxes.length;

        const badge = document.getElementById('selected_counter_badge');
        const countText = document.getElementById('summary_count_text');
        const chipsContainer = document.getElementById('selected_auditors_chips');
        const modalContainer = document.getElementById('modal_auditor_name');

        if (badge) badge.textContent = count + ' auditor dipilih';
        if (countText) countText.textContent = count + ' auditor';

        if (chipsContainer) {
            if (count === 0) {
                chipsContainer.innerHTML = '<div style="font-size: 12px; color: #DC2626; padding: 6px 0;">Belum ada auditor yang dipilih. Centang minimal satu auditor di atas.</div>';
            } else {
                let html = '';
                checkedBoxes.forEach((cb, idx) => {
                    const nama = cb.getAttribute('data-nama');
                    const kode = cb.getAttribute('data-kode');
                    const keahlian = cb.getAttribute('data-keahlian');
                    const beban = cb.getAttribute('data-beban');
                    const email = cb.getAttribute('data-email');

                    html += `
                        <div style="background-color: #FFFFFF; border: 1px solid #E3EAE5; border-radius: 6px; padding: 10px 14px; display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                            <div>
                                <div style="font-size: 13px; font-weight: 700; color: #203B2E;">${idx + 1}. ${nama} <span style="font-size: 11px; font-weight: 500; color: #6A7C70;">(${kode})</span></div>
                                <div style="font-size: 11px; color: #7B8B7F; margin-top: 2px;">Keahlian: ${keahlian} • Beban: ${beban} aktif • ${email}</div>
                            </div>
                            <span style="font-size: 10px; font-weight: 600; padding: 2px 7px; border-radius: 4px; background-color: #EDF5EE; color: #103F35; white-space: nowrap;">Terpilih</span>
                        </div>
                    `;
                });
                chipsContainer.innerHTML = html;
            }
        }

        if (modalContainer) {
            if (count === 0) {
                modalContainer.innerHTML = '<span style="color: #DC2626;">Belum ada auditor dipilih!</span>';
            } else {
                let modalHtml = '';
                checkedBoxes.forEach((cb, idx) => {
                    const nama = cb.getAttribute('data-nama');
                    const kode = cb.getAttribute('data-kode');
                    modalHtml += `<div>${idx + 1}. ${nama} • ${kode}</div>`;
                });
                modalContainer.innerHTML = modalHtml;
            }
        }
    }

    function openConfirmModal() {
        const checkedBoxes = document.querySelectorAll('.auditor-checkbox:checked');
        if (checkedBoxes.length === 0) {
            alert('Silakan pilih minimal satu auditor terlebih dahulu.');
            return;
        }
        updateSelectedAuditorsSummary();
        const modal = document.getElementById('modal_konfirmasi');
        if (modal) modal.style.display = 'flex';
    }

    function closeConfirmModal() {
        const modal = document.getElementById('modal_konfirmasi');
        if (modal) modal.style.display = 'none';
    }

    function submitPenugasanForm() {
        const checkedBoxes = document.querySelectorAll('.auditor-checkbox:checked');
        if (checkedBoxes.length === 0) {
            alert('Silakan pilih minimal satu auditor terlebih dahulu.');
            return;
        }
        const form = document.getElementById('form_simpan_penugasan');
        if (form) form.submit();
    }

    // Inisialisasi saat DOM selesai dimuat
    document.addEventListener('DOMContentLoaded', function() {
        if (document.querySelectorAll('.auditor-checkbox').length > 0) {
            updateSelectedAuditorsSummary();
        }
    });
</script>
@endsection
