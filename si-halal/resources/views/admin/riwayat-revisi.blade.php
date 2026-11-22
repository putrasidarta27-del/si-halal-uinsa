@extends('layouts.dashboard')

@section('title', 'Riwayat Revisi • SI-HALAL LPH UINSA')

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

    /* Top Cards & Containers */
    .top-summary-card {
        background: #FFFFFF;
        border: 1px solid var(--border-card);
        border-radius: 12px;
        padding: 20px 24px;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .top-summary-left .item-code {
        font-size: 12px;
        font-weight: 600;
        color: #6A7C70;
        margin-bottom: 4px;
    }
    .top-summary-left .item-title {
        font-size: 18px;
        font-weight: 700;
        color: #203B2E;
        margin-bottom: 4px;
    }
    .top-summary-left .item-sub {
        font-size: 12px;
        color: #6A7C70;
    }

    .top-summary-right {
        display: flex;
        align-items: center;
        gap: 36px;
    }
    .meta-stat-block {
        text-align: left;
    }
    .meta-stat-label {
        font-size: 11px;
        color: #6A7C70;
        margin-bottom: 4px;
    }
    .meta-stat-val {
        font-size: 13px;
        font-weight: 600;
        color: #203B2E;
    }
    .meta-stat-sub {
        font-size: 11px;
        color: #7B8B7F;
        margin-top: 2px;
    }

    /* Status Badges */
    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 500;
        white-space: nowrap;
    }
    .badge-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        display: inline-block;
    }

    /* Status Colors */
    .badge-amber {
        background-color: #FFFBEB;
        color: #B45309;
        border: 1px solid #FEF3C7;
    }
    .badge-amber .badge-dot {
        background-color: #D97706;
    }

    .badge-blue {
        background-color: #EFF6FF;
        color: #1D4ED8;
        border: 1px solid #DBEAFE;
    }
    .badge-blue .badge-dot {
        background-color: #3B82F6;
    }

    .badge-green {
        background-color: #ECFDF5;
        color: #047857;
        border: 1px solid #D1FAE5;
    }
    .badge-green .badge-dot {
        background-color: #10B981;
    }

    .badge-gray {
        background-color: #F3F4F6;
        color: #6B7280;
        border: 1px solid #E5E7EB;
    }
    .badge-gray .badge-dot {
        background-color: #9CA3AF;
    }

    /* Two Column Layout */
    .revisi-grid {
        display: grid;
        grid-template-columns: 380px 1fr;
        gap: 20px;
        align-items: start;
        margin-bottom: 24px;
    }
    @media (max-width: 1024px) {
        .revisi-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Left Column: Timeline List */
    .timeline-card {
        background: #FFFFFF;
        border: 1px solid var(--border-card);
        border-radius: 12px;
        padding: 20px;
    }
    .timeline-card-header {
        margin-bottom: 18px;
    }
    .timeline-card-header h3 {
        font-size: 15px;
        font-weight: 700;
        color: #203B2E;
        margin-bottom: 4px;
    }
    .timeline-card-header p {
        font-size: 11px;
        color: #6A7C70;
    }

    .timeline-item-entry {
        display: flex;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 10px;
        border: 1px solid #E3EAE5;
        background: #FFFFFF;
        margin-bottom: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
        color: inherit;
    }
    .timeline-item-entry:hover {
        border-color: #103F35;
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
        background-color: #103F35;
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
        color: #6A7C70;
    }

    .entry-body {
        flex: 1;
    }
    .entry-meta-row {
        font-size: 11px;
        color: #6A7C70;
        margin-bottom: 6px;
    }
    .entry-title {
        font-size: 13px;
        font-weight: 600;
        color: #203B2E;
        margin-bottom: 8px;
    }
    .entry-desc {
        font-size: 11px;
        color: #6A7C70;
        line-height: 1.5;
    }

    /* Right Column: Detail Pane */
    .detail-pane {
        background: #FFFFFF;
        border: 1px solid var(--border-card);
        border-radius: 12px;
        padding: 24px;
    }
    .detail-pane-tag {
        font-size: 10px;
        font-weight: 700;
        color: #6A7C70;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 6px;
    }
    .detail-pane-title {
        font-size: 18px;
        font-weight: 700;
        color: #203B2E;
        margin-bottom: 6px;
    }
    .detail-pane-meta {
        font-size: 11px;
        color: #6A7C70;
        margin-bottom: 14px;
    }

    /* Sections within Detail Pane */
    .pane-section {
        margin-top: 20px;
    }
    .pane-section-title {
        font-size: 13px;
        font-weight: 700;
        color: #203B2E;
        margin-bottom: 10px;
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
        border: 1px solid #E3EAE5;
        border-radius: 8px;
        padding: 14px 16px;
        margin-top: 14px;
        margin-bottom: 16px;
    }
    .pane-box-neutral .box-title {
        font-size: 12px;
        font-weight: 700;
        color: #203B2E;
        margin-bottom: 4px;
    }
    .pane-box-neutral .box-desc {
        font-size: 12px;
        color: #6A7C70;
        line-height: 1.5;
    }

    /* Document Item Cards */
    .doc-item-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        border: 1px solid #E3EAE5;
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
        color: #103F35;
    }
    .doc-item-filename {
        font-size: 12px;
        font-weight: 600;
        color: #203B2E;
        margin-bottom: 2px;
    }
    .doc-item-meta {
        font-size: 11px;
        color: #6A7C70;
    }

    /* Ordered List for Catatan */
    .catatan-ol {
        margin: 0;
        padding-left: 20px;
        color: #203B2E;
        font-size: 12px;
        line-height: 1.6;
    }
    .catatan-ol li {
        margin-bottom: 6px;
    }

    /* Footer Metadata & Notice */
    .pane-footer-meta {
        font-size: 11px;
        color: #6A7C70;
        margin-top: 20px;
        margin-bottom: 16px;
    }
    .pane-footer-meta strong {
        color: #203B2E;
    }

    .pane-readonly-notice {
        background-color: #F8FAF9;
        border: 1px solid #E3EAE5;
        border-radius: 6px;
        padding: 8px 14px;
        font-size: 11px;
        color: #6A7C70;
    }

    /* Bottom Info Banner */
    .bottom-info-banner {
        background: #F4F7F5;
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 12px;
        color: #6A7C70;
        margin-top: 20px;
    }
</style>
@endsection

@section('content')

    {{-- ========================================================================= --}}
    {{-- 1. VIEW MODE: DAFTAR RIWAYAT REVISI (Frame 09) --}}
    {{-- ========================================================================= --}}
    @if ($viewMode === 'index')

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Riwayat Revisi</h2>
                <p>Telusuri catatan auditor, dokumen revisi, dan hasil pemeriksaan ulang setiap pengajuan.</p>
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

        <div class="card" style="margin-bottom: 24px;">
            <!-- Card Header: Title & Meta -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 12px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <h3 style="font-size: 16px; font-weight: 700; color: #203B2E; margin: 0;">Daftar Pengajuan</h3>
                    <span style="background-color: #F0F4F2; color: #103F35; font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 12px;">
                        • {{ $totalFiltered }} pengajuan
                    </span>
                </div>
                <div style="font-size: 12px; color: #6A7C70;">
                    Data contoh • {{ date('d F Y') }}
                </div>
            </div>

            <!-- Search Bar -->
            <form method="GET" action="{{ route('admin.riwayat') }}" style="margin-bottom: 20px;">
                <div style="position: relative;">
                    <span style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #6A7C70; display: flex; align-items: center;">
                        <img src="{{ asset('images/icon-search.svg') }}" alt="Cari" width="16" height="16">
                    </span>
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari nomor pengajuan atau nama pelaku usaha"
                           style="width: 100%; padding: 10px 14px 10px 40px; border: 1px solid #E3EAE5; border-radius: 8px; font-size: 12px; color: #203B2E; outline: none; background: #FFFFFF;">
                </div>
            </form>

            <!-- Table -->
            <div style="overflow-x: auto;">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Nomor Pengajuan</th>
                            <th>Nama Pelaku Usaha</th>
                            <th>Nama Produk</th>
                            <th>Jumlah Revisi</th>
                            <th>Status Pemeriksaan</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengajuanList as $item)
                            <tr>
                                <td style="font-weight: 600; color: #203B2E;">
                                    {{ $item->nomor_pengajuan }}
                                </td>
                                <td style="color: #203B2E; font-weight: 500;">
                                    {{ $item->nama_usaha }}
                                </td>
                                <td style="color: #6A7C70;">
                                    {{ $item->nama_produk ?? '-' }}
                                </td>
                                <td style="color: #203B2E; font-size: 12px;">
                                    {{ $item->jumlah_revisi }} revisi
                                </td>
                                <td>
                                    @php
                                        $st = $item->status_pemeriksaan;
                                    @endphp
                                    @if ($st === 'Selesai diperiksa')
                                        <span class="badge-status badge-green">
                                            <span class="badge-dot"></span>
                                            • Selesai diperiksa
                                        </span>
                                    @elseif ($st === 'Menunggu perbaikan')
                                        <span class="badge-status badge-amber">
                                            <span class="badge-dot"></span>
                                            • Menunggu perbaikan
                                        </span>
                                    @elseif ($st === 'Pemeriksaan ulang')
                                        <span class="badge-status badge-blue">
                                            <span class="badge-dot"></span>
                                            • Pemeriksaan ulang
                                        </span>
                                    @else
                                        <span class="badge-status badge-gray">
                                            <span class="badge-dot"></span>
                                            • Belum diperiksa
                                        </span>
                                    @endif
                                </td>
                                <td style="text-align: right;">
                                    <a href="{{ route('admin.riwayat.show', $item->id_pengajuan) }}" class="btn-table-action" style="padding: 6px 14px; font-size: 11px; text-decoration: none;">
                                        Lihat Riwayat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px 16px; color: #6A7C70;">
                                    Tidak ada data pengajuan yang sesuai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Table Footer & Pagination -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px; flex-wrap: wrap; gap: 12px; font-size: 12px; color: #6A7C70;">
                <div>
                    Menampilkan {{ $pengajuanList->firstItem() ?? 0 }}-{{ $pengajuanList->lastItem() ?? 0 }} dari {{ $pengajuanList->total() }} pengajuan
                </div>
                <div>
                    {{ $pengajuanList->links() }}
                </div>
            </div>
        </div>

        <div class="bottom-info-banner">
            Riwayat bersifat hanya-baca. Catatan, dokumen revisi, dan hasil pemeriksaan tidak dapat diedit atau dihapus.
        </div>

    {{-- ========================================================================= --}}
    {{-- 2. VIEW MODE: DETAIL RIWAYAT (Frame 09.1, 09.2, 09.3) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'detail')

        <!-- Breadcrumb -->
        <div class="breadcrumb-row">
            <a href="{{ route('admin.riwayat') }}">Riwayat Revisi</a>
            <span class="breadcrumb-separator">/</span>
            <span style="color: #6A7C70;">{{ $pengajuan->nomor_pengajuan }}</span>
            <span class="breadcrumb-separator">/</span>
            <span style="color: #203B2E; font-weight: 500;">Detail riwayat</span>
        </div>

        <!-- Page Header -->
        <div class="welcome-row" style="margin-bottom: 20px;">
            <div class="welcome-text">
                <h2>Detail Riwayat Revisi</h2>
                <p>Riwayat perbaikan dan pemeriksaan ulang pengajuan sertifikasi halal.</p>
            </div>
            <div style="display: flex; align-items: center; gap: 12px;">
                <span style="background-color: #F0F4F2; color: #6A7C70; font-size: 11px; font-weight: 500; padding: 6px 12px; border-radius: 20px;">
                    • Hanya-baca
                </span>
                <a href="{{ route('admin.riwayat') }}" class="btn-table-action" style="padding: 8px 16px; font-size: 12px; text-decoration: none;">
                    Kembali ke Daftar
                </a>
            </div>
        </div>

        <!-- Top Summary Card -->
        <div class="top-summary-card">
            <div class="top-summary-left">
                <div class="item-code">{{ $pengajuan->nomor_pengajuan }}</div>
                <div class="item-title">{{ $pengajuan->nama_usaha }}</div>
                <div class="item-sub">
                    {{ $produk->nama_produk ?? 'Produk Halal' }} • {{ $jumlahRevisi }} kali revisi
                </div>
            </div>

            <div class="top-summary-right">
                <div class="meta-stat-block">
                    <div class="meta-stat-label">Auditor Penanggung Jawab</div>
                    <div class="meta-stat-val">{{ $pengajuan->nama_auditor ?? 'Belum ditugaskan' }}</div>
                    <div class="meta-stat-sub">Data contoh • Auditor LPH UINSA</div>
                </div>

                <div class="meta-stat-block">
                    <div class="meta-stat-label">Status Pemeriksaan</div>
                    <div>
                        @if ($statusPemeriksaan === 'Selesai diperiksa')
                            <span class="badge-status badge-green">
                                <span class="badge-dot"></span>
                                • Selesai diperiksa
                            </span>
                        @elseif ($statusPemeriksaan === 'Menunggu perbaikan')
                            <span class="badge-status badge-amber">
                                <span class="badge-dot"></span>
                                • Menunggu perbaikan
                            </span>
                        @elseif ($statusPemeriksaan === 'Pemeriksaan ulang')
                            <span class="badge-status badge-blue">
                                <span class="badge-dot"></span>
                                • Pemeriksaan ulang
                            </span>
                        @else
                            <span class="badge-status badge-gray">
                                <span class="badge-dot"></span>
                                • Belum diperiksa
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Two Column Revisi Grid -->
        <div class="revisi-grid">
            <!-- Left Column: Linimasa Revisi (Urut dari TERLAMA ke TERBARU) -->
            <div class="timeline-card">
                <div class="timeline-card-header">
                    <h3>Linimasa Revisi {{ sprintf('%02d', $putaranRevisi) }}</h3>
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
                                    {{ \App\Http\Controllers\RiwayatRevisiController::formatWaktuWib($stage['waktu']) }}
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
                                        <span class="badge-dot"></span>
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

                {{-- Detail Pane 1: Catatan Perbaikan Auditor (Frame 09.1) --}}
                <div id="pane-catatan" class="stage-pane" style="{{ $selectedKey === 'catatan' ? '' : 'display: none;' }}">
                    @php
                        $stage1 = collect($stages)->firstWhere('key', 'catatan');
                    @endphp
                    <div class="detail-pane-tag">DETAIL ENTRI • REVISI {{ sprintf('%02d', $putaranRevisi) }}</div>
                    <div class="detail-pane-title">Catatan perbaikan auditor</div>
                    <div class="detail-pane-meta">
                        {{ \App\Http\Controllers\RiwayatRevisiController::formatWaktuWib($stage1['waktu'] ?? null) }}
                    </div>

                    <div style="margin-bottom: 16px;">
                        <span class="badge-status badge-amber">
                            <span class="badge-dot"></span>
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
                                Batas pengiriman: {{ \App\Http\Controllers\RiwayatRevisiController::formatTanggal($catatanList[0]->batas_waktu_revisi) }}.
                            @endif
                        </div>
                    </div>

                    <div class="pane-footer-meta">
                        <div>Dicatat oleh</div>
                        <strong>{{ $pengajuan->nama_auditor ?? 'Nur Aini, S.TP., M.Si.' }} • Auditor</strong>
                    </div>

                    <div class="pane-readonly-notice">
                        Arsip hanya-baca. Entri dan berkas revisi tidak dapat diedit atau dihapus.
                    </div>
                </div>

                {{-- Detail Pane 2: Dokumen Revisi Diterima (Frame 09.2) --}}
                <div id="pane-dokumen" class="stage-pane" style="{{ $selectedKey === 'dokumen' ? '' : 'display: none;' }}">
                    @php
                        $stage2 = collect($stages)->firstWhere('key', 'dokumen');
                    @endphp
                    <div class="detail-pane-tag">DETAIL ENTRI • REVISI {{ sprintf('%02d', $putaranRevisi) }}</div>
                    <div class="detail-pane-title">Dokumen revisi diterima</div>
                    <div class="detail-pane-meta">
                        {{ \App\Http\Controllers\RiwayatRevisiController::formatWaktuWib($stage2['waktu'] ?? null) }}
                    </div>

                    <div style="margin-bottom: 16px;">
                        <span class="badge-status badge-green">
                            <span class="badge-dot"></span>
                            • {{ $stage2['status_tahap'] ?? 'Diterima dan disimpan' }}
                        </span>
                    </div>

                    <div class="pane-box-neutral">
                        <div class="box-title">Penerimaan Dokumen</div>
                        <div class="box-desc">
                            @if(!empty($dokumenRevisiList) && count($dokumenRevisiList) > 0 && !empty($dokumenRevisiList[0]->tanggal_diterima_lph))
                                Dikirim oleh pelaku usaha pada {{ \App\Http\Controllers\RiwayatRevisiController::formatWaktuWib($dokumenRevisiList[0]->tanggal_diterima_lph) }}. Seluruh berkas diterima dan disimpan.
                            @else
                                Dikirim oleh pelaku usaha pada 19 Nov 2026 pukul 14.30 WIB. Kedua berkas diterima dan disimpan.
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

                {{-- Detail Pane 3: Hasil Pemeriksaan Ulang (Frame 09.3) --}}
                <div id="pane-pemeriksaan" class="stage-pane" style="{{ $selectedKey === 'pemeriksaan' ? '' : 'display: none;' }}">
                    @php
                        $stage3 = collect($stages)->firstWhere('key', 'pemeriksaan');
                    @endphp
                    <div class="detail-pane-tag">DETAIL ENTRI • REVISI {{ sprintf('%02d', $putaranRevisi) }}</div>
                    <div class="detail-pane-title">Hasil pemeriksaan ulang</div>
                    <div class="detail-pane-meta">
                        {{ \App\Http\Controllers\RiwayatRevisiController::formatWaktuWib($stage3['waktu'] ?? null) }}
                    </div>

                    <div style="margin-bottom: 16px;">
                        <span class="badge-status badge-green">
                            <span class="badge-dot"></span>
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
                        Diperiksa oleh {{ $pengajuan->nama_auditor ?? 'Nur Aini, S.TP., M.Si.' }} pada {{ \App\Http\Controllers\RiwayatRevisiController::formatTanggal($stage3['waktu'] ?? now()) }}.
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

    {{-- ========================================================================= --}}
    {{-- 3. VIEW MODE: BELUM ADA RIWAYAT (Frame 09.4) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'empty')

        <!-- Breadcrumb -->
        <div class="breadcrumb-row">
            <a href="{{ route('admin.riwayat') }}">Riwayat Revisi</a>
            <span class="breadcrumb-separator">/</span>
            <span style="color: #6A7C70;">{{ $pengajuan->nomor_pengajuan }}</span>
            <span class="breadcrumb-separator">/</span>
            <span style="color: #203B2E; font-weight: 500;">Detail riwayat</span>
        </div>

        <!-- Page Header -->
        <div class="welcome-row" style="margin-bottom: 20px;">
            <div class="welcome-text">
                <h2>Detail Riwayat Revisi</h2>
                <p>Riwayat perbaikan dan pemeriksaan ulang pengajuan sertifikasi halal.</p>
            </div>
            <a href="{{ route('admin.riwayat') }}" class="btn-table-action" style="padding: 8px 16px; font-size: 12px; text-decoration: none;">
                Kembali ke Daftar
            </a>
        </div>

        <!-- Top Summary Card -->
        <div class="top-summary-card">
            <div class="top-summary-left">
                <div class="item-code">{{ $pengajuan->nomor_pengajuan }}</div>
                <div class="item-title">{{ $pengajuan->nama_usaha }}</div>
                <div class="item-sub">
                    {{ $produk->nama_produk ?? 'Produk Halal' }}
                </div>
            </div>

            <div class="top-summary-right">
                <div class="meta-stat-block">
                    <div class="meta-stat-label">Auditor Penanggung Jawab</div>
                    <div class="meta-stat-val">{{ $pengajuan->nama_auditor ?? 'Belum ditugaskan' }}</div>
                </div>
            </div>
        </div>

        <!-- Empty State Card (Frame 09.4) -->
        <div class="card" style="padding: 70px 24px; text-align: center; margin-bottom: 24px;">
            <div style="width: 56px; height: 56px; margin: 0 auto 18px auto; background-color: #E8F5E9; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #103F35;">
                <img src="{{ asset('images/icon-history.svg') }}" alt="Riwayat" width="28" height="28">
            </div>

            <h3 style="font-size: 18px; font-weight: 700; color: #203B2E; margin-bottom: 8px;">
                Belum ada riwayat revisi
            </h3>
            <p style="font-size: 12px; color: #6A7C70; max-width: 480px; margin: 0 auto 16px auto; line-height: 1.6;">
                Pengajuan ini belum memiliki catatan perbaikan dari auditor.<br>
                Riwayat akan ditampilkan setelah proses revisi dimulai.
            </p>

            <div style="display: inline-block; font-size: 11px; color: #6A7C70; background: #F8FAF9; padding: 4px 12px; border-radius: 12px;">
                0 revisi • Belum diperiksa
            </div>
        </div>

        <div class="bottom-info-banner">
            Riwayat revisi hanya dapat dilihat dan tidak dapat diedit atau dihapus.
        </div>

    {{-- ========================================================================= --}}
    {{-- 4. VIEW MODE: GAGAL DIMUAT (Frame 09.5) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'error')

        <!-- Breadcrumb -->
        <div class="breadcrumb-row">
            <a href="{{ route('admin.riwayat') }}">Riwayat Revisi</a>
            @if(!empty($pengajuan))
                <span class="breadcrumb-separator">/</span>
                <span style="color: #6A7C70;">{{ $pengajuan->nomor_pengajuan }}</span>
                <span class="breadcrumb-separator">/</span>
                <span style="color: #203B2E; font-weight: 500;">Detail riwayat</span>
            @endif
        </div>

        <!-- Page Header -->
        <div class="welcome-row" style="margin-bottom: 20px;">
            <div class="welcome-text">
                <h2>Detail Riwayat Revisi</h2>
                <p>Riwayat perbaikan dan pemeriksaan ulang pengajuan sertifikasi halal.</p>
            </div>
            <a href="{{ route('admin.riwayat') }}" class="btn-table-action" style="padding: 8px 16px; font-size: 12px; text-decoration: none;">
                Kembali ke Daftar
            </a>
        </div>

        @if(!empty($pengajuan))
            <!-- Top Summary Card -->
            <div class="top-summary-card">
                <div class="top-summary-left">
                    <div class="item-code">{{ $pengajuan->nomor_pengajuan }}</div>
                    <div class="item-title">{{ $pengajuan->nama_usaha }}</div>
                    <div class="item-sub">
                        {{ $produk->nama_produk ?? 'Produk Halal' }}
                    </div>
                </div>

                <div class="top-summary-right">
                    <div class="meta-stat-block">
                        <div class="meta-stat-label">Auditor Penanggung Jawab</div>
                        <div class="meta-stat-val">{{ $pengajuan->nama_auditor ?? 'Nur Aini, S.TP., M.Si.' }}</div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Error State Card (Frame 09.5) -->
        <div class="card" style="padding: 70px 24px; text-align: center; margin-bottom: 24px;">
            <div style="width: 56px; height: 56px; margin: 0 auto 18px auto; background-color: #FEE2E2; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #DC2626; font-size: 24px; font-weight: 700;">
                !
            </div>

            <h3 style="font-size: 18px; font-weight: 700; color: #203B2E; margin-bottom: 8px;">
                Riwayat revisi gagal dimuat
            </h3>
            <p style="font-size: 12px; color: #6A7C70; max-width: 480px; margin: 0 auto 20px auto; line-height: 1.6;">
                Terjadi kendala saat mengambil riwayat revisi.<br>
                Coba muat ulang untuk menampilkan data.
            </p>

            <div style="margin-bottom: 18px;">
                <a href="{{ url()->current() }}" class="btn-action-primary" style="background-color: #103F35; color: #FFFFFF; padding: 10px 24px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block;">
                    Coba Lagi
                </a>
            </div>

            <div style="font-size: 11px; color: #7B8B7F;">
                Kegagalan memuat tidak berarti riwayat pengajuan kosong.
            </div>
        </div>

        <div class="bottom-info-banner">
            Riwayat revisi hanya dapat dilihat dan tidak dapat diedit atau dihapus.
        </div>

    @endif

@endsection
