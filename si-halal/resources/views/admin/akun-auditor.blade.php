@extends('layouts.dashboard')

@section('title', 'Verifikasi Akun Auditor • SI-HALAL LPH UINSA')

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

    /* Summary Stats Grid */
    .stats-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .stats-grid-3 {
            grid-template-columns: 1fr;
        }
    }
    .stat-card-akun {
        background: #FFFFFF;
        border: 1px solid var(--border-card, #EAEFEA);
        border-radius: 10px;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    .stat-akun-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .stat-akun-title {
        font-size: 13px;
        font-weight: 600;
        color: #203B2E;
    }
    .stat-akun-sub {
        font-size: 11px;
        color: #6A7C70;
    }
    .stat-akun-val {
        font-size: 32px;
        font-weight: 700;
        line-height: 1;
    }

    /* Status Badges */
    .badge-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }
    .badge-menunggu {
        background-color: #FFF8EE;
        color: #B45309;
        border: 1px solid #FDE68A;
    }
    .badge-disetujui {
        background-color: #ECFDF5;
        color: #047857;
        border: 1px solid #D1FAE5;
    }
    .badge-ditolak {
        background-color: #FDE8E8;
        color: #9B1C1C;
        border: 1px solid #F8B4B4;
    }

    /* Filter & Search Form */
    .filter-input {
        padding: 9px 12px;
        border: 1px solid #E3EAE5;
        border-radius: 6px;
        font-size: 12px;
        color: #203B2E;
        background-color: #FFFFFF;
        outline: none;
        transition: border-color 0.15s ease;
    }
    .filter-input:focus {
        border-color: #103F35;
    }
    .filter-select {
        padding: 9px 12px;
        border: 1px solid #E3EAE5;
        border-radius: 6px;
        font-size: 12px;
        color: #203B2E;
        background-color: #FFFFFF;
        outline: none;
        cursor: pointer;
        transition: border-color 0.15s ease;
    }
    .filter-select:focus {
        border-color: #103F35;
    }

    /* Table */
    .table-akun {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }
    .table-akun th {
        background-color: #FAFCFA;
        color: #6A7C70;
        font-weight: 600;
        padding: 12px 14px;
        text-align: left;
        border-bottom: 1px solid #EAEFEA;
        font-size: 11px;
    }
    .table-akun td {
        padding: 14px;
        border-bottom: 1px solid #EAEFEA;
        vertical-align: middle;
        color: #203B2E;
    }
    .table-akun tr:hover td {
        background-color: #FBFDFB;
    }

    /* Action Buttons */
    .btn-action-detail {
        background-color: #FFFFFF;
        border: 1px solid #D0DDD5;
        color: #203B2E;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: all 0.15s ease;
    }
    .btn-action-detail:hover {
        background-color: #F4F7F5;
        border-color: #103F35;
    }
    .btn-action-approve {
        background-color: #103F35;
        border: none;
        color: #FFFFFF;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        display: inline-block;
        transition: background-color 0.15s ease;
    }
    .btn-action-approve:hover {
        background-color: #0c3028;
    }
    .btn-action-reject {
        background-color: #FFFFFF;
        border: 1px solid #F8B4B4;
        color: #B91C1C;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        display: inline-block;
        transition: all 0.15s ease;
    }
    .btn-action-reject:hover {
        background-color: #FDE8E8;
    }

    /* Custom Pagination */
    .custom-pagination {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .pagination-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        color: #203B2E;
        background: #FFFFFF;
        border: 1px solid #D0DDD5;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .pagination-btn:hover:not(.disabled):not(.active) {
        background: #F4F7F5;
        border-color: #103F35;
    }
    .pagination-btn.active {
        background: #103F35;
        color: #FFFFFF;
        border-color: #103F35;
        font-weight: 600;
    }
    .pagination-btn.disabled {
        color: #A3B5AA;
        border-color: #EAEFEA;
        background: #FAFCFB;
        cursor: not-allowed;
    }
    .pagination-ellipsis {
        padding: 6px 8px;
        color: #6A7C70;
        font-size: 12px;
    }

    /* Modal Backdrop and Card */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.55);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .modal-card {
        background: #103F35;
        border-radius: 12px;
        max-width: 480px;
        width: 100%;
        padding: 28px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
        color: #FFFFFF;
        box-sizing: border-box;
    }
    .modal-tag {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.6px;
        color: #E5B869;
        margin-bottom: 8px;
        text-transform: uppercase;
    }
    .modal-title {
        font-size: 19px;
        font-weight: 700;
        color: #FFFFFF;
        margin-bottom: 8px;
    }
    .modal-desc {
        font-size: 13px;
        color: #C9D8D0;
        line-height: 1.5;
        margin-bottom: 18px;
    }
    .modal-inner-card {
        background: #184E42;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 22px;
    }
    .modal-auditor-name {
        font-weight: 700;
        font-size: 14px;
        color: #FFFFFF;
        margin-bottom: 4px;
    }
    .modal-auditor-sub {
        font-size: 12px;
        color: #A2BEB2;
    }
    .modal-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
    }
    .modal-btn-cancel {
        background: #FFFFFF;
        color: #203B2E;
        border: none;
        padding: 9px 20px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .modal-btn-cancel:hover {
        background: #EAEFEA;
    }
    .modal-btn-submit-approve {
        background: #E5B869;
        color: #103F35;
        border: none;
        padding: 9px 20px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .modal-btn-submit-approve:hover {
        background: #d6a858;
    }
    .modal-btn-submit-reject {
        background: #C81E1E;
        color: #FFFFFF;
        border: none;
        padding: 9px 20px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .modal-btn-submit-reject:hover {
        background: #b01818;
    }
</style>
@endsection

@section('content')

    {{-- ========================================================================= --}}
    {{-- 1. VIEW MODE: DAFTAR VERIFIKASI AKUN AUDITOR (Frame 24, 24.4, 24.5) --}}
    {{-- ========================================================================= --}}
    @if ($viewMode === 'index')

        <!-- Header Halaman -->
        <div class="welcome-row" style="margin-bottom: 16px;">
            <div class="welcome-text">
                <h2>Verifikasi Akun Auditor</h2>
                <p>Tinjau pendaftaran dan kelola persetujuan akses auditor ke sistem LPH.</p>
            </div>
        </div>

        <!-- Banner Sukses (Frame 24.4) -->
        @if (session('success'))
            <div style="background-color: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; border-radius: 8px; padding: 12px 18px; margin-bottom: 20px; font-size: 13px; font-weight: 500;">
                {{ session('success') }}
            </div>
        @endif

        <!-- Banner Error Sesi -->
        @if (session('error'))
            <div style="background-color: #FDE8E8; border: 1px solid #F8B4B4; color: #9B1C1C; border-radius: 8px; padding: 12px 18px; margin-bottom: 20px; font-size: 13px; font-weight: 500;">
                {{ session('error') }}
            </div>
        @endif

        <!-- 3 Kartu Ringkasan Status (Frame 24) -->
        <div class="stats-grid-3">
            <!-- Menunggu -->
            <div class="stat-card-akun">
                <div class="stat-akun-info">
                    <div class="stat-akun-title">Menunggu</div>
                    <div class="stat-akun-sub">Perlu ditinjau Admin LPH</div>
                </div>
                <div class="stat-akun-val" style="color: #B45309;">
                    {{ $countMenunggu ?? 0 }}
                </div>
            </div>

            <!-- Disetujui -->
            <div class="stat-card-akun">
                <div class="stat-akun-info">
                    <div class="stat-akun-title">Disetujui</div>
                    <div class="stat-akun-sub">Akun auditor aktif</div>
                </div>
                <div class="stat-akun-val" style="color: #103F35;">
                    {{ $countDisetujui ?? 0 }}
                </div>
            </div>

            <!-- Ditolak -->
            <div class="stat-card-akun">
                <div class="stat-akun-info">
                    <div class="stat-akun-title">Ditolak</div>
                    <div class="stat-akun-sub">Pendaftaran tidak disetujui</div>
                </div>
                <div class="stat-akun-val" style="color: #9B1C1C;">
                    {{ $countDitolak ?? 0 }}
                </div>
            </div>
        </div>

        <!-- Card Tabel & Filter -->
        <div class="card" style="margin-bottom: 24px; padding: 20px;">
            <!-- Form Pencarian dan Filter -->
            <form method="GET" action="{{ route('admin.akun') }}" style="display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 20px; flex-wrap: wrap;">
                <!-- Kolom Kiri: Search Input -->
                <div style="position: relative; flex: 1; min-width: 260px; max-width: 420px;">
                    <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); display: flex; align-items: center; pointer-events: none;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#6A7C70" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </span>
                    <input type="text"
                           name="search"
                           value="{{ $search ?? '' }}"
                           placeholder="Cari nama, username, atau email..."
                           class="filter-input"
                           style="width: 100%; padding-left: 36px; box-sizing: border-box;">
                </div>

                <!-- Info Jumlah Akun -->
                <div style="font-size: 12px; color: #6A7C70; white-space: nowrap;">
                    {{ $totalAkun ?? 0 }} akun terdaftar
                </div>

                <!-- Kolom Kanan: Filter Status -->
                <div style="min-width: 170px;">
                    <select name="status" class="filter-select" style="width: 100%;" onchange="this.form.submit()">
                        <option value="Semua status" {{ ($statusFilter ?? '') === 'Semua status' || empty($statusFilter) ? 'selected' : '' }}>Semua status</option>
                        <option value="Menunggu" {{ ($statusFilter ?? '') === 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="Disetujui" {{ ($statusFilter ?? '') === 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="Ditolak" {{ ($statusFilter ?? '') === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
            </form>

            @if ($auditorList->isEmpty())
                {{-- Empty State (Frame 24.5) --}}
                <div style="text-align: center; padding: 60px 20px;">
                    <div style="width: 56px; height: 56px; border-radius: 50%; background-color: #ECFDF5; border: 2px solid #D1FAE5; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 16px;">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#047857" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                    <div style="font-size: 16px; font-weight: 700; color: #203B2E; margin-bottom: 6px;">
                        Tidak ada akun yang menunggu verifikasi.
                    </div>
                    <div style="font-size: 13px; color: #6A7C70; max-width: 420px; margin: 0 auto;">
                        Semua pendaftaran telah ditinjau. Akun baru akan muncul di sini.
                    </div>
                </div>
            @else
                <!-- Tabel Daftar Akun Auditor (Frame 24) -->
                <div style="overflow-x: auto;">
                    <table class="table-akun">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>No. registrasi</th>
                                <th>Keahlian</th>
                                <th>Tanggal daftar</th>
                                <th>Status</th>
                                <th style="text-align: right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($auditorList as $auditor)
                                <tr>
                                    <td style="font-weight: 600; color: #203B2E;">
                                        {{ $auditor->nama }}
                                    </td>
                                    <td style="color: #6A7C70;">
                                        {{ $auditor->username }}
                                    </td>
                                    <td style="color: #6A7C70;">
                                        {{ $auditor->email }}
                                    </td>
                                    <td style="color: #203B2E; font-size: 12px;">
                                        {{ $auditor->no_registrasi_auditor ?? '-' }}
                                    </td>
                                    <td style="color: #6A7C70;">
                                        {{ $auditor->keahlian ?? '-' }}
                                    </td>
                                    <td style="color: #6A7C70;">
                                        {{ \App\Http\Controllers\AdminAkunAuditorController::formatTanggalSingkat($auditor->created_at) }}
                                    </td>
                                    <td>
                                        @if ($auditor->status_verifikasi === 'Menunggu')
                                            <span class="badge-status badge-menunggu">Menunggu</span>
                                        @elseif ($auditor->status_verifikasi === 'Disetujui')
                                            <span class="badge-status badge-disetujui">Disetujui</span>
                                        @elseif ($auditor->status_verifikasi === 'Ditolak')
                                            <span class="badge-status badge-ditolak">Ditolak</span>
                                        @else
                                            <span class="badge-status" style="background: #F3F4F6; color: #6B7280;">{{ $auditor->status_verifikasi }}</span>
                                        @endif
                                    </td>
                                    <td style="text-align: right; white-space: nowrap;">
                                        <div style="display: inline-flex; align-items: center; gap: 8px;">
                                            <a href="{{ route('admin.akun.show', $auditor->id_user) }}" class="btn-action-detail">
                                                Detail
                                            </a>

                                            @if ($auditor->status_verifikasi === 'Menunggu')
                                                <button type="button"
                                                        class="btn-action-approve"
                                                        onclick="openModalSetujui('{{ $auditor->id_user }}', '{{ addslashes($auditor->nama) }}', '{{ addslashes($auditor->email) }}', '{{ addslashes($auditor->no_registrasi_auditor ?? '-') }}')">
                                                    Setujui
                                                </button>
                                                <button type="button"
                                                        class="btn-action-reject"
                                                        onclick="openModalTolak('{{ $auditor->id_user }}', '{{ addslashes($auditor->nama) }}', '{{ addslashes($auditor->email) }}', '{{ addslashes($auditor->no_registrasi_auditor ?? '-') }}')">
                                                    Tolak
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Footer Tabel & Paginasi (Frame 24) -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px; flex-wrap: wrap; gap: 12px; font-size: 12px; color: #6A7C70; padding-top: 16px; border-top: 1px solid #EAEFEA;">
                    <div>
                        Menampilkan {{ $auditorList->firstItem() ?? 0 }}-{{ $auditorList->lastItem() ?? 0 }} dari {{ $auditorList->total() }} akun
                    </div>

                    <div class="custom-pagination">
                        {{-- Tombol Sebelumnya --}}
                        @if ($auditorList->onFirstPage())
                            <span class="pagination-btn disabled">Sebelumnya</span>
                        @else
                            <a href="{{ $auditorList->previousPageUrl() }}" class="pagination-btn">Sebelumnya</a>
                        @endif

                        {{-- Angka Halaman --}}
                        @for ($page = 1; $page <= $auditorList->lastPage(); $page++)
                            @if ($page == $auditorList->currentPage())
                                <span class="pagination-btn active">{{ $page }}</span>
                            @elseif ($page <= 3 || $page > $auditorList->lastPage() - 2 || abs($page - $auditorList->currentPage()) <= 1)
                                <a href="{{ $auditorList->url($page) }}" class="pagination-btn">{{ $page }}</a>
                            @elseif ($page == 4 && $auditorList->lastPage() > 6)
                                <span class="pagination-ellipsis">...</span>
                            @endif
                        @endfor

                        {{-- Tombol Selanjutnya --}}
                        @if ($auditorList->hasMorePages())
                            <a href="{{ $auditorList->nextPageUrl() }}" class="pagination-btn">Selanjutnya</a>
                        @else
                            <span class="pagination-btn disabled">Selanjutnya</span>
                        @endif
                    </div>
                </div>
            @endif
        </div>

    {{-- ========================================================================= --}}
    {{-- 2. VIEW MODE: DETAIL AKUN AUDITOR (Frame 24.1) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'detail')

        <!-- Breadcrumb -->
        <div class="breadcrumb-row">
            <a href="{{ route('admin.akun') }}">Verifikasi Akun</a>
            <span class="breadcrumb-separator">/</span>
            <span style="color: #203B2E; font-weight: 500;">Detail Akun Auditor</span>
        </div>

        <!-- Header Halaman -->
        <div class="welcome-row" style="margin-bottom: 20px;">
            <div class="welcome-text">
                <h2>Detail Akun Auditor</h2>
            </div>
        </div>

        <!-- Card Detail Auditor -->
        <div class="card" style="margin-bottom: 24px; padding: 28px;">
            <!-- Header Kartu: Nama & Status Badge -->
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 14px; margin-bottom: 28px;">
                <div>
                    <h3 style="font-size: 22px; font-weight: 700; color: #203B2E; margin: 0 0 6px 0;">
                        {{ $auditor->nama }}
                    </h3>
                    <div style="font-size: 13px; color: #6A7C70;">
                        Pendaftaran auditor • {{ $auditor->no_registrasi_auditor ?? '-' }}
                    </div>
                </div>
                <div>
                    @if ($auditor->status_verifikasi === 'Menunggu')
                        <span class="badge-status badge-menunggu" style="font-size: 12px; padding: 5px 12px;">Menunggu</span>
                    @elseif ($auditor->status_verifikasi === 'Disetujui')
                        <span class="badge-status badge-disetujui" style="font-size: 12px; padding: 5px 12px;">Disetujui</span>
                    @elseif ($auditor->status_verifikasi === 'Ditolak')
                        <span class="badge-status badge-ditolak" style="font-size: 12px; padding: 5px 12px;">Ditolak</span>
                    @endif
                </div>
            </div>

            <!-- Grid 2 Kolom Data Auditor -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px 40px; margin-bottom: 24px;">
                <!-- Nama lengkap -->
                <div>
                    <div style="font-size: 11px; color: #6A7C70; margin-bottom: 4px;">Nama lengkap</div>
                    <div style="font-size: 14px; font-weight: 600; color: #203B2E;">{{ $auditor->nama }}</div>
                </div>

                <!-- Username -->
                <div>
                    <div style="font-size: 11px; color: #6A7C70; margin-bottom: 4px;">Username</div>
                    <div style="font-size: 14px; font-weight: 600; color: #203B2E;">{{ $auditor->username }}</div>
                </div>

                <!-- Email -->
                <div>
                    <div style="font-size: 11px; color: #6A7C70; margin-bottom: 4px;">Email</div>
                    <div style="font-size: 14px; font-weight: 600; color: #203B2E;">{{ $auditor->email }}</div>
                </div>

                <!-- No. telepon -->
                <div>
                    <div style="font-size: 11px; color: #6A7C70; margin-bottom: 4px;">No. telepon</div>
                    <div style="font-size: 14px; font-weight: 600; color: #203B2E;">{{ $auditor->no_telepon ?? '-' }}</div>
                </div>

                <!-- No. registrasi auditor -->
                <div>
                    <div style="font-size: 11px; color: #6A7C70; margin-bottom: 4px;">No. registrasi auditor</div>
                    <div style="font-size: 14px; font-weight: 600; color: #203B2E;">{{ $auditor->no_registrasi_auditor ?? '-' }}</div>
                </div>

                <!-- Keahlian -->
                <div>
                    <div style="font-size: 11px; color: #6A7C70; margin-bottom: 4px;">Keahlian</div>
                    <div style="font-size: 14px; font-weight: 600; color: #203B2E;">{{ $auditor->keahlian ?? '-' }}</div>
                </div>

                <!-- Tanggal daftar -->
                <div>
                    <div style="font-size: 11px; color: #6A7C70; margin-bottom: 4px;">Tanggal daftar</div>
                    <div style="font-size: 14px; font-weight: 600; color: #203B2E;">
                        {{ \App\Http\Controllers\AdminAkunAuditorController::formatTanggalLengkap($auditor->created_at) }}
                    </div>
                </div>

                <!-- Peran akun -->
                <div>
                    <div style="font-size: 11px; color: #6A7C70; margin-bottom: 4px;">Peran akun</div>
                    <div style="font-size: 14px; font-weight: 600; color: #203B2E;">Auditor</div>
                </div>
            </div>

            <!-- Banner Pemberitahuan Status Menunggu (Frame 24.1) -->
            @if ($auditor->status_verifikasi === 'Menunggu')
                <div style="background-color: #FEF8EE; border: 1px solid #FDE68A; border-radius: 8px; padding: 14px 18px; color: #92400E; font-size: 13px; font-weight: 500; margin-top: 24px;">
                    Akun belum aktif. Auditor hanya dapat masuk setelah disetujui Admin LPH.
                </div>
            @endif
        </div>

        <!-- Tombol Aksi di Bawah Card (Frame 24.1) -->
        <div style="display: flex; align-items: center; gap: 12px; margin-top: 16px;">
            @if ($auditor->status_verifikasi === 'Menunggu')
                <button type="button"
                        class="btn-action-approve"
                        style="padding: 10px 24px; font-size: 13px;"
                        onclick="openModalSetujui('{{ $auditor->id_user }}', '{{ addslashes($auditor->nama) }}', '{{ addslashes($auditor->email) }}', '{{ addslashes($auditor->no_registrasi_auditor ?? '-') }}')">
                    Setujui
                </button>
                <button type="button"
                        class="btn-action-reject"
                        style="background-color: #C81E1E; border: none; color: #FFFFFF; padding: 10px 24px; font-size: 13px;"
                        onclick="openModalTolak('{{ $auditor->id_user }}', '{{ addslashes($auditor->nama) }}', '{{ addslashes($auditor->email) }}', '{{ addslashes($auditor->no_registrasi_auditor ?? '-') }}')">
                    Tolak
                </button>
            @endif

            <a href="{{ route('admin.akun') }}"
               class="btn-action-detail"
               style="padding: 10px 24px; font-size: 13px;">
                Kembali
            </a>
        </div>

    {{-- ========================================================================= --}}
    {{-- 3. VIEW MODE: ERROR / GAGAL DIMUAT (Frame 24.6) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'error')

        <!-- Header Halaman -->
        <div class="welcome-row" style="margin-bottom: 16px;">
            <div class="welcome-text">
                <h2>Verifikasi Akun Auditor</h2>
                <p>Tinjau pendaftaran dan kelola persetujuan akses auditor ke sistem LPH.</p>
            </div>
        </div>

        <!-- Alert Error Banner dengan Tombol Coba Lagi (Frame 24.6) -->
        <div style="background-color: #FDE8E8; border: 1px solid #F8B4B4; border-radius: 8px; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
            <div style="color: #9B1C1C; font-size: 13px; font-weight: 500;">
                {{ $errorMessage ?? 'Gagal memuat data verifikasi akun. Periksa koneksi Anda lalu coba lagi.' }}
            </div>
            <div>
                <a href="{{ route('admin.akun') }}"
                   style="background-color: #9B1C1C; color: #FFFFFF; border-radius: 6px; padding: 8px 18px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-block;">
                    Coba Lagi
                </a>
            </div>
        </div>

        <!-- Kartu Ringkasan Status -->
        <div class="stats-grid-3">
            <div class="stat-card-akun">
                <div class="stat-akun-info">
                    <div class="stat-akun-title">Menunggu</div>
                    <div class="stat-akun-sub">Perlu ditinjau Admin LPH</div>
                </div>
                <div class="stat-akun-val" style="color: #B45309;">
                    {{ $countMenunggu ?? 0 }}
                </div>
            </div>

            <div class="stat-card-akun">
                <div class="stat-akun-info">
                    <div class="stat-akun-title">Disetujui</div>
                    <div class="stat-akun-sub">Akun auditor aktif</div>
                </div>
                <div class="stat-akun-val" style="color: #103F35;">
                    {{ $countDisetujui ?? 0 }}
                </div>
            </div>

            <div class="stat-card-akun">
                <div class="stat-akun-info">
                    <div class="stat-akun-title">Ditolak</div>
                    <div class="stat-akun-sub">Pendaftaran tidak disetujui</div>
                </div>
                <div class="stat-akun-val" style="color: #9B1C1C;">
                    {{ $countDitolak ?? 0 }}
                </div>
            </div>
        </div>

        <!-- Tampilan Konten Error (Frame 24.6) -->
        <div class="card" style="text-align: center; padding: 80px 20px; min-height: 320px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
            <div style="font-size: 36px; font-weight: 800; color: #C81E1E; line-height: 1; margin-bottom: 16px;">
                !
            </div>
            <div style="font-size: 17px; font-weight: 700; color: #203B2E; margin-bottom: 6px;">
                Data akun belum dapat ditampilkan
            </div>
            <div style="font-size: 13px; color: #6A7C70; max-width: 440px;">
                Data pendaftaran tetap tersimpan. Silakan coba muat ulang.
            </div>
        </div>

    @endif

    {{-- ========================================================================= --}}
    {{-- MODAL KONFIRMASI PERSETUJUAN (Frame 24.2) --}}
    {{-- ========================================================================= --}}
    <div id="modalSetujui" class="modal-overlay" style="display: none;">
        <div class="modal-card">
            <div class="modal-tag">KONFIRMASI PERSETUJUAN</div>
            <div class="modal-title">Setujui akun auditor?</div>
            <div class="modal-desc">
                Akun <span id="modalSetujuiNamaText"></span> akan diaktifkan dan dapat digunakan untuk masuk sebagai Auditor.
            </div>

            <div class="modal-inner-card">
                <div id="modalSetujuiNama" class="modal-auditor-name"></div>
                <div id="modalSetujuiDetail" class="modal-auditor-sub"></div>
            </div>

            <form id="formSetujui" method="POST" action="">
                @csrf
                <div class="modal-actions">
                    <button type="button" class="modal-btn-cancel" onclick="closeModalSetujui()">Batal</button>
                    <button type="submit" class="modal-btn-submit-approve">Ya, Setujui</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- MODAL KONFIRMASI PENOLAKAN (Frame 24.3) --}}
    {{-- ========================================================================= --}}
    <div id="modalTolak" class="modal-overlay" style="display: none;">
        <div class="modal-card">
            <div class="modal-tag">KONFIRMASI PENOLAKAN</div>
            <div class="modal-title">Tolak pendaftaran?</div>
            <div class="modal-desc">
                Pendaftaran <span id="modalTolakNamaText"></span> akan ditolak. Akun tidak akan diaktifkan dan belum dapat mengakses sistem.
            </div>

            <div class="modal-inner-card">
                <div id="modalTolakNama" class="modal-auditor-name"></div>
                <div id="modalTolakDetail" class="modal-auditor-sub"></div>
            </div>

            <form id="formTolak" method="POST" action="">
                @csrf
                <div class="modal-actions">
                    <button type="button" class="modal-btn-cancel" onclick="closeModalTolak()">Batal</button>
                    <button type="submit" class="modal-btn-submit-reject">Ya, Tolak</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@section('extra-js')
<script>
    // Modal Konfirmasi Persetujuan (Frame 24.2)
    function openModalSetujui(id, name, email, reg) {
        document.getElementById('modalSetujuiNamaText').textContent = name;
        document.getElementById('modalSetujuiNama').textContent = name;
        document.getElementById('modalSetujuiDetail').textContent = email + (reg && reg !== '-' ? ' • ' + reg : '');
        document.getElementById('formSetujui').action = '{{ url("/admin/akun-auditor") }}/' + id + '/setujui';
        document.getElementById('modalSetujui').style.display = 'flex';
    }

    function closeModalSetujui() {
        document.getElementById('modalSetujui').style.display = 'none';
    }

    // Modal Konfirmasi Penolakan (Frame 24.3)
    function openModalTolak(id, name, email, reg) {
        document.getElementById('modalTolakNamaText').textContent = name;
        document.getElementById('modalTolakNama').textContent = name;
        document.getElementById('modalTolakDetail').textContent = email + (reg && reg !== '-' ? ' • ' + reg : '');
        document.getElementById('formTolak').action = '{{ url("/admin/akun-auditor") }}/' + id + '/tolak';
        document.getElementById('modalTolak').style.display = 'flex';
    }

    function closeModalTolak() {
        document.getElementById('modalTolak').style.display = 'none';
    }

    // Tutup modal jika klik di luar area modal card
    window.addEventListener('click', function(event) {
        var modalSetujui = document.getElementById('modalSetujui');
        var modalTolak = document.getElementById('modalTolak');
        if (event.target === modalSetujui) {
            closeModalSetujui();
        }
        if (event.target === modalTolak) {
            closeModalTolak();
        }
    });
</script>
@endsection
