@extends('layouts.dashboard')

@section('title', 'Verifikasi Pembayaran • SI-HALAL LPH UINSA')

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
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }
    .stat-card-verif {
        background: #FFFFFF;
        border: 1px solid var(--border-card);
        border-radius: 10px;
        padding: 20px 24px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    .stat-card-verif.terverifikasi {
        border-left: 4px solid #103F35;
    }
    .stat-card-verif.belum-terverifikasi {
        border-left: 4px solid #C4973B;
    }
    .stat-verif-title {
        font-size: 12px;
        font-weight: 500;
        color: #6A7C70;
    }
    .stat-verif-body {
        display: flex;
        align-items: baseline;
        gap: 16px;
        margin-top: 10px;
    }
    .stat-verif-number {
        font-size: 32px;
        font-weight: 700;
        line-height: 1;
    }
    .stat-verif-number.green {
        color: #103F35;
    }
    .stat-verif-number.amber {
        color: #203B2E;
    }
    .stat-verif-sub {
        font-size: 12px;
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

    /* Status Pills */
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
    .btn-table-action:hover {
        background-color: #F6F8F6;
        color: #103F35;
        border-color: #CBD9D0;
    }
    .btn-table-action:active,
    .btn-table-action:focus-visible {
        background-color: #E8F0EA;
        color: #103F35;
        border-color: #CBD9D0;
    }

    .payment-edit-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px 18px;
        margin-top: 16px;
    }
    .payment-edit-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }
    .payment-edit-field.full-width {
        grid-column: 1 / -1;
    }
    .payment-edit-field label {
        font-size: 11px;
        font-weight: 600;
        color: #203B2E;
    }
    .payment-edit-field input {
        width: 100%;
        min-height: 38px;
        border: 1px solid #D5DFD8;
        border-radius: 6px;
        padding: 8px 10px;
        font: inherit;
        font-size: 12px;
        color: #203B2E;
        background: #FFFFFF;
    }
    .payment-edit-field input:focus {
        outline: 2px solid rgba(16, 63, 53, 0.16);
        border-color: #103F35;
    }
    .payment-edit-field textarea {
        width: 100%;
        border: 1px solid #D5DFD8;
        border-radius: 6px;
        padding: 9px 11px;
        font-family: inherit;
        font-size: 12px;
        color: #203B2E;
        background: #FFFFFF;
        resize: vertical;
    }
    .payment-edit-field textarea:focus {
        outline: 2px solid rgba(16, 63, 53, 0.16);
        border-color: #103F35;
    }
    .btn-payment-save {
        background: #103F35;
        color: #FFFFFF;
        border: 0;
        border-radius: 6px;
        padding: 10px 18px;
        font: inherit;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-payment-save:hover,
    .btn-payment-save:active,
    .btn-payment-save:focus-visible {
        background: #0B3028;
        color: #FFFFFF;
    }
    @media (max-width: 640px) {
        .payment-edit-grid {
            grid-template-columns: 1fr;
        }
        .payment-edit-field.full-width {
            grid-column: auto;
        }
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

    /* Detail Page Styles */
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
        .stats-grid-2 {
            grid-template-columns: 1fr;
        }
    }

    /* Custom Checkbox Row */
    .custom-check-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        cursor: pointer;
        user-select: none;
    }
    .custom-check-row input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: #103F35;
        cursor: pointer;
    }
    .custom-check-text {
        font-size: 12px;
        color: #203B2E;
        font-weight: 500;
    }

    /* Custom Radio Option Cards */
    .radio-group-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 8px;
    }
    .radio-card-option {
        border: 1px solid #D5DFD8;
        border-radius: 8px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        background: #FFFFFF;
        transition: all 0.15s;
    }
    .radio-card-option:hover {
        border-color: #103F35;
    }
    .radio-card-option.selected {
        border-color: #103F35;
        background-color: #F4F8F5;
    }
    .radio-card-option input[type="radio"] {
        accent-color: #103F35;
        cursor: pointer;
        width: 16px;
        height: 16px;
    }
    .radio-card-label {
        font-size: 12px;
        font-weight: 600;
        color: #203B2E;
    }
</style>
@endsection

@section('content')

    {{-- ========================================================================= --}}
    {{-- 1. VIEW MODE: DAFTAR VERIFIKASI PEMBAYARAN (Frame 06) --}}
    {{-- ========================================================================= --}}
    @if ($viewMode === 'index')

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Verifikasi Pembayaran</h2>
                <p>Kelola dan periksa status pembayaran pengajuan sertifikasi halal.</p>
            </div>
            <a href="{{ route('admin.tarif-pembayaran') }}" class="btn-action-secondary" style="padding: 9px 14px; text-decoration: none;">
                Atur Tarif
            </a>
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

        <!-- 2 Stat Cards Top (Frame 06) -->
        <div class="stats-grid-2">
            <div class="stat-card-verif terverifikasi">
                <div class="stat-verif-title">Terverifikasi</div>
                <div class="stat-verif-body">
                    <div class="stat-verif-number green">{{ $statTerverifikasi }}</div>
                    <div class="stat-verif-sub">Pengajuan siap ditugaskan kepada auditor</div>
                </div>
            </div>

            <div class="stat-card-verif belum-terverifikasi">
                <div class="stat-verif-title">Belum Terverifikasi</div>
                <div class="stat-verif-body">
                    <div class="stat-verif-number amber">{{ $statBelumTerverifikasi }}</div>
                    <div class="stat-verif-sub">Menunggu pemeriksaan atau perbaikan pembayaran</div>
                </div>
            </div>
        </div>

        <!-- Main Card: Daftar Pembayaran -->
        <div class="card" style="padding: 0; overflow: hidden;">
            <div class="card-header-clean" style="padding: 18px 20px 10px 20px; margin-bottom: 0;">
                <div class="card-title-group">
                    <h3 style="font-size: 14px; font-weight: 600; color: #203B2E;">Daftar Pembayaran</h3>
                </div>
                <div style="font-size: 10px; color: #7B8B7F;">
                    {{ $totalPembayaran }} pengajuan • Data contoh • {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}
                </div>
            </div>

            <!-- Filter & Search Form -->
            <form action="{{ route('admin.pembayaran') }}" method="GET" class="filter-bar">
                <div class="search-box">
                    <img src="{{ asset('images/icon-search.svg') }}" alt="Search" width="18" height="18">
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nomor pengajuan atau nama pelaku usaha">
                </div>

                <select name="status_pembayaran" class="filter-select" onchange="this.form.submit()">
                    <option value="" {{ empty($statusFilter) ? 'selected' : '' }}>Semua status pembayaran</option>
                    <option value="Terverifikasi" {{ ($statusFilter ?? '') === 'Terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                    <option value="Belum Terverifikasi" {{ ($statusFilter ?? '') === 'Belum Terverifikasi' ? 'selected' : '' }}>Belum Terverifikasi</option>
                </select>
            </form>

            <!-- Table -->
            <div class="table-container">
                <table class="clean-table">
                    <thead>
                        <tr>
                            <th style="padding-left: 20px; width: 170px;">Nomor Pengajuan</th>
                            <th style="width: 250px;">Nama Pelaku Usaha</th>
                            <th style="width: 140px;">Tanggal Pengajuan</th>
                            <th style="width: 190px;">Informasi Pembayaran</th>
                            <th style="width: 180px;">Status Pembayaran</th>
                            <th style="padding-right: 20px; width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pembayaranList as $p)
                            <tr>
                                <td style="padding-left: 20px;">
                                    <span class="code-reg" style="font-weight: 600; color: #103F35;">{{ $p->nomor_pengajuan }}</span>
                                </td>
                                <td class="biz-name" style="font-weight: 500; color: #203B2E;">
                                    {{ $p->nama_usaha }}
                                </td>
                                <td style="color: #4A5B50; font-size: 11px;">
                                    {{ \Carbon\Carbon::parse($p->tanggal_pengajuan)->isoFormat('D MMM Y') }}
                                </td>
                                <td>
                                    <div style="font-size: 12px; font-weight: 600; color: #203B2E;">
                                        {{ $p->nominal_pembayaran ? 'Rp' . number_format($p->nominal_pembayaran, 0, ',', '.') : 'Belum tersedia' }}
                                    </div>
                                    <div style="font-size: 10px; color: #7B8B7F; margin-top: 2px;">
                                        {{ $p->informasi_pembayaran ?? 'Bukti belum diterima' }}
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $isTerverif = ($p->status_pembayaran === 'Terverifikasi');
                                        $pillClass = $isTerverif ? 'pill-terverifikasi' : 'pill-belum-terverifikasi';
                                        $labelStatus = $isTerverif ? 'Terverifikasi' : 'Belum Terverifikasi';
                                    @endphp
                                    <span class="status-pill {{ $pillClass }}">
                                        <span class="status-dot"></span>
                                        <span>• {{ $labelStatus }}</span>
                                    </span>
                                </td>
                                <td style="padding-right: 20px;">
                                    <a href="{{ route('admin.pembayaran.show', $p->id_pembayaran) }}" class="btn-table-action">
                                        {{ $isTerverif ? 'Lihat Detail' : 'Periksa' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 36px 20px; color: #7B8B7F;">
                                    Tidak ada data pembayaran yang sesuai dengan kriteria pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar -->
            <div class="pagination-bar">
                <div>
                    Menampilkan {{ $pembayaranList->firstItem() ?? 0 }}-{{ $pembayaranList->lastItem() ?? 0 }} dari {{ $pembayaranList->total() }} pembayaran
                </div>

                @if ($pembayaranList->hasPages())
                    <div class="pagination-links">
                        @if ($pembayaranList->onFirstPage())
                            <span class="page-btn disabled">Sebelumnya</span>
                        @else
                            <a href="{{ $pembayaranList->previousPageUrl() }}" class="page-btn">Sebelumnya</a>
                        @endif

                        @foreach ($pembayaranList->getUrlRange(1, $pembayaranList->lastPage()) as $page => $url)
                            @if ($page == $pembayaranList->currentPage())
                                <span class="page-btn active">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($pembayaranList->hasMorePages())
                            <a href="{{ $pembayaranList->nextPageUrl() }}" class="page-btn">Berikutnya</a>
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
        </div>

    {{-- ========================================================================= --}}
    {{-- 2. VIEW MODE: DETAIL PEMBAYARAN (Frame 06.1 - 06.5) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'detail')

        @php
            $isSuccess = session('action_status') === 'saved';
            $isError = session('db_error') || ($errors->any() && old('form_action') === 'verify');
            $isTerverifikasi = ($pembayaran->status_pembayaran === 'Terverifikasi');
            $hasBeenChecked = !empty($pembayaran->tanggal_verifikasi) || !empty($pembayaran->catatan_verifikasi);
        @endphp

        <!-- Breadcrumb -->
        <div class="breadcrumb-row">
            <a href="{{ route('admin.pembayaran') }}">Verifikasi Pembayaran</a>
            <span class="breadcrumb-separator">/</span>
            <span style="color: #203B2E; font-weight: 500;">{{ $pengajuan->nomor_pengajuan }}</span>
            <span class="breadcrumb-separator">/</span>
            <span>Detail pembayaran</span>
        </div>

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Detail Pembayaran</h2>
                <p>Periksa informasi pembayaran dan tetapkan hasil verifikasi pengajuan.</p>
            </div>
            <div>
                <a href="{{ route('admin.pembayaran') }}" class="btn-table-action" style="padding: 8px 16px; font-size: 12px;">
                    Kembali ke Daftar
                </a>
            </div>
        </div>

        <!-- Status Alert Banner -->
        @if ($isSuccess)
            <!-- Frame 06.2: Verifikasi berhasil disimpan -->
            <div style="background-color: #EDF5EE; border: 1px solid #A7F3D0; color: #065F46; padding: 14px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <div style="font-weight: 700; font-size: 13px; color: #103F35;">Verifikasi berhasil disimpan</div>
                    <div style="font-size: 12px; color: #2D6A4F; margin-top: 2px;">
                        @if ($isTerverifikasi)
                            Status Terverifikasi tersimpan. Pengajuan siap ditugaskan kepada auditor.
                        @else
                            Status Belum Terverifikasi tersimpan. Pengajuan belum dapat ditugaskan kepada auditor.
                        @endif
                    </div>
                </div>
                <div>
                    <span class="status-pill {{ $isTerverifikasi ? 'pill-terverifikasi' : 'pill-belum-terverifikasi' }}">
                        <span class="status-dot"></span>
                        <span>• {{ $pembayaran->status_pembayaran }}</span>
                    </span>
                </div>
            </div>

        @elseif ($isError)
            <!-- Frame 06.5: Verifikasi gagal disimpan -->
            <div style="background-color: #FEF2F2; border: 1px solid #FCA5A5; color: #991B1B; padding: 14px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <div style="font-weight: 700; font-size: 13px; color: #991B1B;">Verifikasi gagal disimpan</div>
                    <div style="font-size: 12px; color: #B91C1C; margin-top: 2px;">
                        {{ session('db_error') ?? ($errors->first() ?: 'Perubahan belum tersimpan. Periksa koneksi Anda, lalu coba lagi. Catatan tetap tersedia.') }}
                    </div>
                </div>
                <div>
                    <span class="status-pill pill-belum-terverifikasi">
                        <span class="status-dot"></span>
                        <span>• {{ $pembayaran->status_pembayaran }}</span>
                    </span>
                </div>
            </div>

        @elseif ($isTerverifikasi)
            <!-- Frame 06.1: Pembayaran telah terverifikasi -->
            <div style="background-color: #EDF5EE; border: 1px solid #A7F3D0; color: #065F46; padding: 14px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <div style="font-weight: 700; font-size: 13px; color: #103F35;">Pembayaran telah terverifikasi</div>
                    <div style="font-size: 12px; color: #2D6A4F; margin-top: 2px;">
                        Pengajuan siap ditugaskan kepada auditor.
                    </div>
                </div>
                <div>
                    <span class="status-pill pill-terverifikasi">
                        <span class="status-dot"></span>
                        <span>• Terverifikasi</span>
                    </span>
                </div>
            </div>

        @elseif ($hasBeenChecked)
            <!-- Frame 06.3: Pembayaran belum sesuai -->
            <div style="background-color: #FAF2DE; border: 1px solid #F5E6BF; color: #89661E; padding: 14px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <div style="font-weight: 700; font-size: 13px; color: #89661E;">Pembayaran belum sesuai</div>
                    <div style="font-size: 12px; color: #A68032; margin-top: 2px;">
                        Pengajuan belum dapat ditugaskan kepada auditor.
                    </div>
                </div>
                <div>
                    <span class="status-pill pill-belum-terverifikasi">
                        <span class="status-dot"></span>
                        <span>• Belum Terverifikasi</span>
                    </span>
                </div>
            </div>

        @else
            <!-- Frame 06.4: Pembayaran menunggu pemeriksaan -->
            <div style="background-color: #FAF2DE; border: 1px solid #F5E6BF; color: #89661E; padding: 14px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <div style="font-weight: 700; font-size: 13px; color: #89661E;">Pembayaran menunggu pemeriksaan</div>
                    <div style="font-size: 12px; color: #A68032; margin-top: 2px;">
                        Periksa kesesuaian informasi pembayaran sebelum menyimpan hasil verifikasi.
                    </div>
                </div>
                <div>
                    <span class="status-pill pill-belum-terverifikasi">
                        <span class="status-dot"></span>
                        <span>• Belum Terverifikasi</span>
                    </span>
                </div>
            </div>
        @endif

        <!-- 2-Column Content Layout (Left: Informasi Pembayaran & Log, Right: Form Verifikasi) -->
        <div class="detail-grid-container">

            <!-- LEFT COLUMN -->
            <div>
                <!-- Card 1: Informasi Pembayaran -->
                <div class="card" style="padding: 24px;">
                    <h3 style="font-size: 15px; font-weight: 600; color: #203B2E; margin-bottom: 16px;">
                        Informasi Pembayaran
                    </h3>

                    <!-- Identity Box -->
                    <div style="background-color: #F8FAF9; border: 1px solid #E3EAE5; border-radius: 8px; padding: 16px 20px; margin-bottom: 24px;">
                        <div style="font-size: 12px; font-weight: 600; color: #103F35;">{{ $pengajuan->nomor_pengajuan }}</div>
                        <div style="font-size: 15px; font-weight: 600; color: #203B2E; margin-top: 2px;">{{ $pelaku->nama_usaha }}</div>
                        <div style="font-size: 11px; color: #6A7C70; margin-top: 6px;">
                            Skala: {{ $pelaku->skala_usaha ?: 'Belum dipilih' }} • Jenis usaha: {{ $pelaku->jenis_usaha ?: 'Belum dipilih' }}
                        </div>
                        <div style="font-size: 11px; color: #6A7C70; margin-top: 4px;">
                            Lokasi produksi: {{ $produk->lokasi_produksi ?? $pelaku->alamat ?? 'Belum tersedia' }}
                        </div>
                    </div>

                    <!-- 2-Column Detail Grid -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px 24px; margin-bottom: 24px;">
                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Tanggal pengajuan</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">
                                {{ \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->isoFormat('D MMMM Y') }}
                            </div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Tanggal pembayaran</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">
                                {{ $pembayaran->tanggal_pembayaran ? \Carbon\Carbon::parse($pembayaran->tanggal_pembayaran)->isoFormat('D MMMM Y, HH.mm') . ' WIB' : 'Belum tersedia' }}
                            </div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Nominal tagihan</div>
                            <div style="font-size: 13px; font-weight: 600; color: #203B2E; margin-top: 3px;">
                                Rp{{ number_format($nominalTagihanTampilan, 0, ',', '.') }}
                            </div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Nominal pembayaran</div>
                            <div style="font-size: 13px; font-weight: 600; color: #203B2E; margin-top: 3px;">
                                {{ $pembayaran->nominal_pembayaran ? 'Rp' . number_format($pembayaran->nominal_pembayaran, 0, ',', '.') : 'Belum tersedia' }}
                            </div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Metode pembayaran</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">
                                {{ $pembayaran->metode_pembayaran ?? 'Transfer bank manual' }}
                            </div>
                        </div>

                        <div>
                            <div style="font-size: 11px; color: #7B8B7F;">Nama pengirim</div>
                            <div style="font-size: 12px; font-weight: 500; color: #203B2E; margin-top: 3px;">
                                {{ $pembayaran->nama_pengirim ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <!-- Proof of Payment Box -->
                    <div style="background-color: #FFFFFF; border: 1px solid #E3EAE5; border-radius: 8px; padding: 14px 18px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                        <div>
                            <div style="font-size: 12px; font-weight: 600; color: #203B2E;">
                                {{ !empty($pembayaran->nama_file_bukti) ? 'Bukti pembayaran tersedia' : 'Bukti belum tersedia' }}
                            </div>
                            <div style="font-size: 11px; color: #7B8B7F; margin-top: 2px;">
                                @if (!empty($pembayaran->nama_file_bukti))
                                    {{ $pembayaran->nama_file_bukti }} • {{ $pembayaran->ukuran_file_bukti ? $pembayaran->ukuran_file_bukti . ' KB' : '420 KB' }}
                                @else
                                    Bukti belum diterima
                                @endif
                            </div>
                        </div>

                        @if (!empty($pembayaran->nama_file_bukti))
                            <div>
                                <a href="{{ route('admin.pembayaran.bukti', $pembayaran->id_pembayaran) }}" target="_blank" class="btn-table-action" style="font-size: 11px; padding: 6px 14px;">
                                    Lihat Bukti
                                </a>
                            </div>
                        @endif
                    </div>

                    <form action="{{ route('admin.pembayaran.update', $pembayaran->id_pembayaran) }}" method="POST" enctype="multipart/form-data" style="border-top: 1px solid #EDF1EA; margin-top: 20px; padding-top: 18px;">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="form_action" value="payment_details">
                        <h4 style="font-size: 13px; font-weight: 600; color: #203B2E;">Ubah informasi pembayaran</h4>
                        <p style="font-size: 11px; color: #6A7C70; margin-top: 4px;">
                            Tarif otomatis mengikuti skala usaha dan pengaturan tarif per km; nominal tetap bisa diedit. Jarak produksi dapat diisi di sini. Berkas JPG, PNG, atau PDF (maksimal 5 MB).
                            <a href="{{ route('admin.tarif-pembayaran') }}" style="color: #103F35; font-weight: 600;">Atur tarif</a>
                        </p>

                        @if ($errors->any() && old('form_action') === 'payment_details')
                            <div role="alert" style="background: #FEF2F2; border: 1px solid #FCA5A5; color: #991B1B; padding: 10px 12px; border-radius: 6px; margin-top: 14px; font-size: 11px;">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        @if (session('payment_details_saved'))
                            <div role="status" style="background: #EDF5EE; border: 1px solid #A7F3D0; color: #065F46; padding: 10px 12px; border-radius: 6px; margin-top: 14px; font-size: 11px;">
                                Informasi pembayaran berhasil diperbarui.
                            </div>
                        @endif

                        @php
                            $nominalTagihanInput = old('nominal_tagihan', $nominalTagihanTampilan);
                            $nominalPembayaranInput = old('nominal_pembayaran', $pembayaran->nominal_pembayaran);
                            $otomatisDefault = $tarifPembayaran
                                && (empty($pembayaran->biaya_ditetapkan_manual) || empty($pembayaran->catatan_perubahan_tagihan));
                            $otomatisDipilih = old('gunakan_tarif_otomatis', $otomatisDefault ? '1' : '0') === '1';
                        @endphp
                        <div class="payment-edit-grid">
                            <div class="payment-edit-field">
                                <label for="nominal_tagihan_display">Nominal tagihan (Rp)</label>
                                <input id="nominal_tagihan_display" type="text" inputmode="numeric" autocomplete="off" maxlength="13" required
                                    value="{{ is_numeric($nominalTagihanInput) ? number_format((float) $nominalTagihanInput, 0, ',', '.') : '' }}"
                                    aria-label="Nominal tagihan dalam rupiah">
                                <input id="nominal_tagihan" name="nominal_tagihan" type="hidden"
                                    value="{{ $nominalTagihanInput }}"
                                    data-base="{{ $nominalDasar }}"
                                    data-rate="{{ $biayaPerKm }}">
                                <input type="hidden" name="gunakan_tarif_otomatis" value="0">
                                <label style="display: flex; align-items: center; gap: 7px; font-size: 10px; font-weight: 500;">
                                    <input id="gunakan_tarif_otomatis" name="gunakan_tarif_otomatis" type="checkbox" value="1"
                                        {{ !$tarifPembayaran ? 'disabled' : '' }}
                                        {{ $otomatisDipilih ? 'checked' : '' }}>
                                    Gunakan hitungan otomatis
                                </label>
                            </div>
                            <div class="payment-edit-field">
                                <label for="jarak_km">Jarak lokasi produksi dari LPH (km, satu arah)</label>
                                <input id="jarak_km" name="jarak_km" type="number" min="0" step="0.01" value="{{ old('jarak_km', $pembayaran->jarak_km ?? 0) }}" required>
                            </div>
                            <div class="payment-edit-field full-width">
                                @if ($tarifPembayaran)
                                    <span style="font-size: 10px; color: #6A7C70;">
                                        Tarif otomatis untuk skala {{ $pelaku->skala_usaha }}: dasar Rp{{ number_format($nominalDasar, 0, ',', '.') }} + jarak × Rp{{ number_format($biayaPerKm, 0, ',', '.') }}/km. Ubah tarif di halaman Atur Tarif. Nominal akhir dapat diedit.
                                    </span>
                                @else
                                    <span style="font-size: 10px; color: #A16207;">
                                        Tarif untuk skala {{ $pelaku->skala_usaha ?: 'usaha belum dipilih' }} belum diatur.
                                        <a href="{{ route('admin.tarif-pembayaran') }}" style="color: #103F35; font-weight: 600;">Atur tarif</a> agar nominal dapat dihitung otomatis berdasarkan skala usaha.
                                    </span>
                                @endif
                            </div>
                            <div class="payment-edit-field">
                                <label for="nominal_pembayaran_display">Nominal pembayaran (Rp)</label>
                                <input id="nominal_pembayaran_display" type="text" inputmode="numeric" autocomplete="off" maxlength="13"
                                    value="{{ is_numeric($nominalPembayaranInput) ? number_format((float) $nominalPembayaranInput, 0, ',', '.') : '' }}"
                                    aria-label="Nominal pembayaran dalam rupiah">
                                <input id="nominal_pembayaran" name="nominal_pembayaran" type="hidden"
                                    value="{{ $nominalPembayaranInput }}">
                            </div>
                            <div class="payment-edit-field full-width">
                                <label for="catatan_perubahan_tagihan">Catatan perubahan nominal</label>
                                <textarea id="catatan_perubahan_tagihan" name="catatan_perubahan_tagihan" rows="2" maxlength="1000"
                                    placeholder="Jelaskan alasan jika nominal tagihan diubah manual">{{ old('catatan_perubahan_tagihan', $pembayaran->catatan_perubahan_tagihan ?? '') }}</textarea>
                                <span style="font-size: 10px; color: #6A7C70;">Wajib diisi jika nominal tagihan diubah dari hasil perhitungan otomatis.</span>
                            </div>
                            <div class="payment-edit-field">
                                <label for="metode_pembayaran">Metode pembayaran</label>
                                <input id="metode_pembayaran" name="metode_pembayaran" type="text" maxlength="50" value="{{ old('metode_pembayaran', $pembayaran->metode_pembayaran ?? 'Transfer bank manual') }}" required>
                            </div>
                            <div class="payment-edit-field">
                                <label for="nama_pengirim">Nama pengirim</label>
                                <input id="nama_pengirim" name="nama_pengirim" type="text" maxlength="100" value="{{ old('nama_pengirim', $pembayaran->nama_pengirim) }}">
                            </div>
                            <div class="payment-edit-field">
                                <label for="tanggal_pembayaran">Tanggal pembayaran</label>
                                <input id="tanggal_pembayaran" name="tanggal_pembayaran" type="datetime-local" value="{{ old('tanggal_pembayaran', $pembayaran->tanggal_pembayaran ? \Carbon\Carbon::parse($pembayaran->tanggal_pembayaran)->format('Y-m-d\TH:i') : '') }}">
                            </div>
                            <div class="payment-edit-field">
                                <label for="bukti_transfer">Unggah bukti transfer</label>
                                <input id="bukti_transfer" name="bukti_transfer" type="file" accept=".jpg,.jpeg,.png,.pdf">
                            </div>
                            <div class="payment-edit-field full-width" style="align-items: flex-end;">
                                <button type="submit" class="btn-payment-save">Simpan Informasi Pembayaran</button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Card 2: Status Log Box (Bawah Kiri) -->
                @if ($isTerverifikasi)
                    <!-- Frame 06.1: Informasi Verifikasi -->
                    <div class="card" style="padding: 20px 24px; margin-top: 20px;">
                        <h3 style="font-size: 14px; font-weight: 600; color: #203B2E; margin-bottom: 14px;">Informasi Verifikasi</h3>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div>
                                <div style="font-size: 11px; color: #7B8B7F;">Tanggal verifikasi</div>
                                <div style="font-size: 12px; font-weight: 600; color: #203B2E; margin-top: 3px;">
                                    {{ $pembayaran->tanggal_verifikasi ? \Carbon\Carbon::parse($pembayaran->tanggal_verifikasi)->isoFormat('D MMM Y, HH.mm') . ' WIB' : '20 Nov 2026, 10.10 WIB' }}
                                </div>
                            </div>
                            <div>
                                <div style="font-size: 11px; color: #7B8B7F;">Petugas verifikasi</div>
                                <div style="font-size: 12px; font-weight: 600; color: #203B2E; margin-top: 3px;">
                                    {{ $petugasVerifikasi->nama_lengkap ?? Auth::user()->nama_lengkap }} • Admin LPH
                                </div>
                            </div>
                        </div>
                    </div>

                @elseif ($hasBeenChecked)
                    <!-- Frame 06.3: Pemeriksaan Terakhir -->
                    <div class="card" style="padding: 20px 24px; margin-top: 20px;">
                        <h3 style="font-size: 14px; font-weight: 600; color: #203B2E; margin-bottom: 14px;">Pemeriksaan Terakhir</h3>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div>
                                <div style="font-size: 11px; color: #7B8B7F;">Tanggal pemeriksaan</div>
                                <div style="font-size: 12px; font-weight: 600; color: #203B2E; margin-top: 3px;">
                                    {{ $pembayaran->tanggal_verifikasi ? \Carbon\Carbon::parse($pembayaran->tanggal_verifikasi)->isoFormat('D MMM Y, HH.mm') . ' WIB' : '20 Nov 2026, 13.10 WIB' }}
                                </div>
                            </div>
                            <div>
                                <div style="font-size: 11px; color: #7B8B7F;">Petugas pemeriksa</div>
                                <div style="font-size: 12px; font-weight: 600; color: #203B2E; margin-top: 3px;">
                                    {{ $petugasVerifikasi->nama_lengkap ?? Auth::user()->nama_lengkap }} • Admin LPH
                                </div>
                            </div>
                        </div>
                    </div>

                @else
                    <!-- Frame 06.4: Pencatatan Pembayaran -->
                    <div class="card" style="padding: 20px 24px; margin-top: 20px;">
                        <h3 style="font-size: 14px; font-weight: 600; color: #203B2E; margin-bottom: 6px;">Pencatatan Pembayaran</h3>
                        <p style="font-size: 11px; color: #6A7C70; line-height: 1.5; margin: 0;">
                            Informasi dan bukti pembayaran dicatat secara manual oleh admin.<br>
                            Halaman ini hanya untuk pemeriksaan, bukan layanan pembayaran online.
                        </p>
                    </div>
                @endif
            </div>

            <!-- RIGHT COLUMN: FORM PEMERIKSAAN KESESUAIAN PEMBAYARAN -->
            <div>
                <div class="card" style="padding: 24px;">
                    <div style="margin-bottom: 20px;">
                        <h3 style="font-size: 15px; font-weight: 600; color: #203B2E;">Pemeriksaan Kesesuaian Pembayaran</h3>
                        <p style="font-size: 11px; color: #6A7C70; margin-top: 2px;">
                            Cocokkan informasi dengan tagihan dan bukti pembayaran.
                        </p>
                    </div>

                    <form id="form_verifikasi" action="{{ route('admin.pembayaran.verify', $pembayaran->id_pembayaran) }}" method="POST">
                        @csrf
                        <input type="hidden" name="form_action" value="verify">

                        <!-- 3 Checkboxes -->
                        <div style="margin-bottom: 24px;">
                            <label class="custom-check-row">
                                <input type="checkbox" name="cek_nominal_sesuai" value="1" id="chk_nominal" {{ old('cek_nominal_sesuai', $pembayaran->cek_nominal_sesuai) ? 'checked' : '' }} onchange="evaluateCheckboxes()">
                                <span class="custom-check-text">Nominal pembayaran sesuai tagihan</span>
                            </label>

                            <label class="custom-check-row">
                                <input type="checkbox" name="cek_identitas_sesuai" value="1" id="chk_identitas" {{ old('cek_identitas_sesuai', $pembayaran->cek_identitas_sesuai) ? 'checked' : '' }} onchange="evaluateCheckboxes()">
                                <span class="custom-check-text">Identitas pengirim sesuai pengajuan</span>
                            </label>

                            <label class="custom-check-row">
                                <input type="checkbox" name="cek_bukti_terbaca" value="1" id="chk_bukti" {{ old('cek_bukti_terbaca', $pembayaran->cek_bukti_terbaca) ? 'checked' : '' }} onchange="evaluateCheckboxes()">
                                <span class="custom-check-text">Bukti pembayaran terbaca dengan jelas</span>
                            </label>
                        </div>

                        <!-- Status Pembayaran Radio Group -->
                        <div style="margin-bottom: 22px;">
                            <label style="display: block; font-size: 11px; font-weight: 600; color: #203B2E; margin-bottom: 6px;">
                                Status Pembayaran
                            </label>

                            @php
                                $selectedStatus = old('status_pembayaran', $pembayaran->status_pembayaran);
                            @endphp

                            <div class="radio-group-container">
                                <label class="radio-card-option {{ $selectedStatus === 'Terverifikasi' ? 'selected' : '' }}" id="radio_opt_terverif">
                                    <input type="radio" name="status_pembayaran" value="Terverifikasi" {{ $selectedStatus === 'Terverifikasi' ? 'checked' : '' }} onchange="handleStatusChange('Terverifikasi')">
                                    <span class="radio-card-label">Terverifikasi</span>
                                </label>

                                <label class="radio-card-option {{ $selectedStatus === 'Belum Terverifikasi' ? 'selected' : '' }}" id="radio_opt_belum_terverif">
                                    <input type="radio" name="status_pembayaran" value="Belum Terverifikasi" {{ $selectedStatus === 'Belum Terverifikasi' ? 'checked' : '' }} onchange="handleStatusChange('Belum Terverifikasi')">
                                    <span class="radio-card-label">Belum Terverifikasi</span>
                                </label>
                            </div>
                        </div>

                        <!-- Catatan Verifikasi -->
                        <div style="margin-bottom: 24px;">
                            <label style="display: block; font-size: 11px; font-weight: 600; color: #203B2E; margin-bottom: 6px;">
                                Catatan Verifikasi <span id="catatan_asterisk" style="color: #EF4444; display: {{ $selectedStatus === 'Belum Terverifikasi' ? 'inline' : 'none' }};">*</span>
                            </label>

                            <textarea id="catatan_verifikasi" name="catatan_verifikasi" rows="4" style="width: 100%; border: 1px solid #D5DFD8; border-radius: 7px; padding: 10px 14px; font-family: inherit; font-size: 12px; color: #203B2E; outline: none; resize: vertical;" placeholder="Tulis hasil pemeriksaan atau alasan pembayaran belum sesuai...">{{ old('catatan_verifikasi', $pembayaran->catatan_verifikasi) }}</textarea>

                            <div id="catatan_caption" style="font-size: 11px; color: #7B8B7F; margin-top: 6px;">
                                @if ($isError)
                                    Status terakhir tetap Belum Terverifikasi hingga berhasil disimpan.
                                @elseif ($selectedStatus === 'Belum Terverifikasi')
                                    Catatan alasan diperlukan untuk status Belum Terverifikasi.
                                @else
                                    Hasil verifikasi digunakan sebagai dasar penugasan auditor.
                                @endif
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div style="display: flex; align-items: center; justify-content: flex-end; gap: 12px; padding-top: 18px; border-top: 1px solid #EDF1EA;">
                            <a href="{{ route('admin.pembayaran') }}" class="btn-table-action" style="padding: 10px 22px; font-size: 12px;">
                                Kembali
                            </a>

                            <button type="submit" id="btn_submit_verif" class="btn-action-primary" style="background-color: #103F35; color: #FFFFFF; padding: 10px 24px; border-radius: 6px; font-size: 12px; font-weight: 600; border: none; cursor: pointer;">
                                {{ $isError ? 'Coba Simpan Lagi' : 'Simpan Verifikasi' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>

    @endif

@endsection

@section('extra-js')
<script>
    function handleStatusChange(status) {
        const optTerverif = document.getElementById('radio_opt_terverif');
        const optBelumTerverif = document.getElementById('radio_opt_belum_terverif');
        const asterisk = document.getElementById('catatan_asterisk');
        const caption = document.getElementById('catatan_caption');
        const textarea = document.getElementById('catatan_verifikasi');

        if (status === 'Terverifikasi') {
            if (optTerverif) optTerverif.classList.add('selected');
            if (optBelumTerverif) optBelumTerverif.classList.remove('selected');
            if (asterisk) asterisk.style.display = 'none';
            if (textarea) textarea.required = false;
            if (caption) caption.textContent = 'Hasil verifikasi digunakan sebagai dasar penugasan auditor.';
        } else {
            if (optTerverif) optTerverif.classList.remove('selected');
            if (optBelumTerverif) optBelumTerverif.classList.add('selected');
            if (asterisk) asterisk.style.display = 'inline';
            if (textarea) textarea.required = true;
            if (caption) caption.textContent = 'Catatan alasan diperlukan untuk status Belum Terverifikasi.';
        }
    }

    function evaluateCheckboxes() {
        const c1 = document.getElementById('chk_nominal');
        const c2 = document.getElementById('chk_identitas');
        const c3 = document.getElementById('chk_bukti');

        const allChecked = c1 && c1.checked && c2 && c2.checked && c3 && c3.checked;
        const textarea = document.getElementById('catatan_verifikasi');

        // Jika semua tercentang dan catatan masih kosong, bantu isi default text jika diinginkan
        if (allChecked && textarea && (!textarea.value || textarea.value.trim() === '')) {
            textarea.value = 'Nominal pembayaran sesuai tagihan. Identitas pengirim sesuai dan bukti transfer terbaca dengan jelas.';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const radios = document.getElementsByName('status_pembayaran');
        for (let i = 0; i < radios.length; i++) {
            if (radios[i].checked) {
                handleStatusChange(radios[i].value);
                break;
            }
        }

        const nominalInput = document.getElementById('nominal_tagihan');
        const nominalDisplay = document.getElementById('nominal_tagihan_display');
        const pembayaranInput = document.getElementById('nominal_pembayaran');
        const pembayaranDisplay = document.getElementById('nominal_pembayaran_display');
        const jarakInput = document.getElementById('jarak_km');
        const otomatisCheckbox = document.getElementById('gunakan_tarif_otomatis');

        const syncCurrencyInput = function (display, hidden) {
            if (!display || !hidden) {
                return;
            }

            const digits = display.value.replace(/\D/g, '');
            hidden.value = digits;
            display.value = digits ? Number(digits).toLocaleString('id-ID') : '';
        };

        if (nominalInput && nominalDisplay && pembayaranInput && pembayaranDisplay) {
            nominalDisplay.addEventListener('input', function () {
                syncCurrencyInput(nominalDisplay, nominalInput);
                if (otomatisCheckbox) {
                    otomatisCheckbox.checked = false;
                }
            });
            pembayaranDisplay.addEventListener('input', function () {
                syncCurrencyInput(pembayaranDisplay, pembayaranInput);
            });
        }

        if (nominalInput && nominalDisplay && jarakInput && otomatisCheckbox) {
            const hitungNominalOtomatis = function () {
                if (!otomatisCheckbox.checked) {
                    return;
                }

                const dasar = Number(nominalInput.dataset.base);
                const perKm = Number(nominalInput.dataset.rate);
                const jarak = Number(jarakInput.value);
                if (Number.isFinite(dasar) && Number.isFinite(perKm) && Number.isFinite(jarak)) {
                    const nominal = Math.round(dasar + (jarak * perKm));
                    nominalInput.value = String(nominal);
                    nominalDisplay.value = nominal.toLocaleString('id-ID');
                } else {
                    nominalInput.value = '';
                    nominalDisplay.value = '';
                }
            };
            jarakInput.addEventListener('input', hitungNominalOtomatis);
            otomatisCheckbox.addEventListener('change', hitungNominalOtomatis);
        }
    });
</script>
@endsection
