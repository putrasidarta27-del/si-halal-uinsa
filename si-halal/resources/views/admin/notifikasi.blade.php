@extends('layouts.dashboard')

@section('title', 'Notifikasi • SI-HALAL LPH UINSA')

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
    .stat-card-notif {
        background: #FFFFFF;
        border: 1px solid var(--border-card);
        border-radius: 10px;
        padding: 16px 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    .stat-notif-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
    }
    .stat-notif-line {
        width: 3px;
        height: 14px;
        border-radius: 2px;
    }
    .stat-notif-title {
        font-size: 11px;
        color: #6A7C70;
        font-weight: 500;
    }
    .stat-notif-val {
        font-size: 24px;
        font-weight: 700;
        color: #203B2E;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .stat-notif-sub {
        font-size: 11px;
        color: #6A7C70;
    }

    /* Status Badges */
    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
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
    .badge-amber {
        background-color: #FFFBEB;
        color: #B45309;
        border: 1px solid #FEF3C7;
    }
    .badge-amber .badge-dot {
        background-color: #D97706;
    }
    .badge-gray {
        background-color: #F3F4F6;
        color: #6B7280;
        border: 1px solid #E5E7EB;
    }

    /* Notification List Items */
    .notif-item {
        display: flex;
        align-items: center;
        padding: 16px 20px;
        border-bottom: 1px solid #EAEFEA;
        transition: all 0.2s ease;
        text-decoration: none;
        color: inherit;
        gap: 16px;
    }
    .notif-item:last-child {
        border-bottom: none;
    }
    .notif-item:hover {
        background-color: #FAFBFB;
    }
    .notif-item.unread {
        background-color: #FFFDF5;
        border-bottom: 1px solid #FDF0D5;
    }
    .notif-item.unread:hover {
        background-color: #FFFBF0;
    }

    .notif-icon-box {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background-color: #F0F4F2;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: #103F35;
    }
    .notif-item.unread .notif-icon-box {
        background-color: #FEF3C7;
        color: #B45309;
    }

    .notif-content {
        flex: 1;
        min-width: 0;
    }
    .notif-title-row {
        font-size: 13px;
        font-weight: 600;
        color: #203B2E;
        margin-bottom: 3px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .notif-item.unread .notif-title-row {
        color: #203B2E;
        font-weight: 700;
    }
    .notif-desc-row {
        font-size: 12px;
        color: #6A7C70;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .notif-cat-col {
        font-size: 12px;
        color: #203B2E;
        font-weight: 500;
        width: 220px;
        flex-shrink: 0;
        text-align: left;
    }
    @media (max-width: 992px) {
        .notif-cat-col {
            display: none;
        }
    }

    .notif-time-col {
        font-size: 11px;
        color: #6A7C70;
        width: 110px;
        flex-shrink: 0;
        text-align: left;
        line-height: 1.4;
    }

    .notif-badge-col {
        width: 110px;
        flex-shrink: 0;
        text-align: right;
    }

    /* Filter Form Elements */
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

    /* Detail View Box */
    .detail-card {
        background: #FFFFFF;
        border: 1px solid var(--border-card);
        border-radius: 12px;
        padding: 28px;
        margin-bottom: 24px;
    }
    .pengajuan-box-card {
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 8px;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 24px;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 16px;
    }

    /* Bottom Info Banner */
    .bottom-info-banner {
        font-size: 11px;
        color: #B45309;
        margin-top: 20px;
        background: transparent;
    }
</style>
@endsection

@section('content')

    {{-- ========================================================================= --}}
    {{-- 1. VIEW MODE: DAFTAR NOTIFIKASI (Frame 10 & Frame 10.4) --}}
    {{-- ========================================================================= --}}
    @if ($viewMode === 'index')

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Notifikasi</h2>
                <p>Pantau pembaruan penugasan auditor, status pemeriksaan, dan catatan perbaikan.</p>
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
            <div class="stat-card-notif">
                <div class="stat-notif-header">
                    <div class="stat-notif-line" style="background-color: #103F35;"></div>
                    <div class="stat-notif-title">Total notifikasi</div>
                </div>
                <div class="stat-notif-val">{{ $totalNotifikasi }}</div>
                <div class="stat-notif-sub">Seluruh pembaruan pengajuan</div>
            </div>

            <div class="stat-card-notif">
                <div class="stat-notif-header">
                    <div class="stat-notif-line" style="background-color: #D4AF37;"></div>
                    <div class="stat-notif-title">Belum dibaca</div>
                </div>
                <div class="stat-notif-val" style="color: #203B2E;">{{ $unreadCount }}</div>
                <div class="stat-notif-sub">Perlu Anda tinjau</div>
            </div>
        </div>

        <!-- Main Notification Card -->
        <div class="card" style="padding: 0; overflow: hidden; margin-bottom: 20px;">
            <!-- Card Header: Title & Meta -->
            <div style="padding: 18px 20px; border-bottom: 1px solid #EAEFEA; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <h3 style="font-size: 15px; font-weight: 700; color: #203B2E; margin: 0;">Semua notifikasi</h3>
                <div style="font-size: 11px; color: #6A7C70;">
                    Terbaru ditampilkan lebih dahulu
                </div>
            </div>

            <!-- Filter Bar -->
            <div style="padding: 14px 20px; border-bottom: 1px solid #EAEFEA; background-color: #FFFFFF; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <form method="GET" action="{{ route('admin.notifikasi') }}" style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                    <select name="kategori" class="filter-select" onchange="this.form.submit()">
                        <option value="">Kategori: Semua kategori</option>
                        @foreach ($validKategori as $kat)
                            <option value="{{ $kat }}" {{ $kategoriFilter === $kat ? 'selected' : '' }}>
                                {{ $kat }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status" class="filter-select" onchange="this.form.submit()">
                        <option value="">Status: Semua status</option>
                        <option value="Belum dibaca" {{ $statusFilter === 'Belum dibaca' ? 'selected' : '' }}>Belum dibaca</option>
                        <option value="Sudah dibaca" {{ $statusFilter === 'Sudah dibaca' ? 'selected' : '' }}>Sudah dibaca</option>
                    </select>

                    @if(!empty($search))
                        <input type="hidden" name="search" value="{{ $search }}">
                    @endif
                </form>

                <div style="display: flex; align-items: center; gap: 12px;">
                    <span style="font-size: 12px; color: #6A7C70;">
                        {{ $filteredCount }} notifikasi
                    </span>

                    @if ($unreadCount > 0)
                        <form method="POST" action="{{ route('admin.notifikasi.baca-semua') }}" style="margin: 0;">
                            @csrf
                            <button type="submit" class="btn-table-action" style="padding: 6px 12px; font-size: 11px; cursor: pointer;">
                                Tandai Semua Dibaca
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Notification Items List -->
            <div>
                @forelse ($notifikasiList as $item)
                    @php
                        $isUnread = ($item->sudah_dibaca == 0);
                        $c = \Carbon\Carbon::parse($item->waktu_dibuat);
                        $months = [
                            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
                            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
                        ];
                        $dateFormatted = $c->format('d') . ' ' . ($months[$c->month] ?? $c->format('M')) . ' ' . $c->format('Y');
                        $timeFormatted = $c->format('H.i') . ' WIB';
                    @endphp
                    <a href="{{ route('admin.notifikasi.show', $item->id_notifikasi) }}" class="notif-item {{ $isUnread ? 'unread' : '' }}">
                        <!-- Icon -->
                        <div class="notif-icon-box">
                            @if ($item->kategori === 'Perubahan Status Pemeriksaan')
                                <img src="{{ asset('images/icon-monitor.svg') }}" alt="Status" width="18" height="18">
                            @elseif ($item->kategori === 'Penugasan Auditor')
                                <img src="{{ asset('images/icon-users.svg') }}" alt="Penugasan" width="18" height="18">
                            @elseif ($item->kategori === 'Catatan Perbaikan')
                                <img src="{{ asset('images/icon-history.svg') }}" alt="Catatan" width="18" height="18">
                            @else
                                <img src="{{ asset('images/icon-file.svg') }}" alt="Dokumen" width="18" height="18">
                            @endif
                        </div>

                        <!-- Content Title & Preview -->
                        <div class="notif-content">
                            <div class="notif-title-row">
                                {{ $item->judul }}
                            </div>
                            <div class="notif-desc-row">
                                {{ $item->isi }}
                            </div>
                        </div>

                        <!-- Category -->
                        <div class="notif-cat-col">
                            {{ $item->kategori }}
                        </div>

                        <!-- Time -->
                        <div class="notif-time-col">
                            <div>{{ $dateFormatted }}</div>
                            <div style="color: #8C9E92;">{{ $timeFormatted }}</div>
                        </div>

                        <!-- Badge -->
                        <div class="notif-badge-col">
                            @if ($isUnread)
                                <span class="badge-status badge-amber">
                                    <span class="badge-dot"></span>
                                    • Belum dibaca
                                </span>
                            @else
                                <span class="badge-status badge-gray">
                                    ✓ Sudah dibaca
                                </span>
                            @endif
                        </div>
                    </a>
                @empty
                    <div style="text-align: center; padding: 48px 20px; color: #6A7C70; font-size: 13px;">
                        Tidak ada notifikasi yang sesuai filter.
                    </div>
                @endforelse
            </div>

            <!-- Footer Pagination -->
            <div style="padding: 16px 20px; border-top: 1px solid #EAEFEA; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; font-size: 12px; color: #6A7C70;">
                <div>
                    Menampilkan {{ $notifikasiList->firstItem() ?? 0 }}-{{ $notifikasiList->lastItem() ?? 0 }} dari {{ $notifikasiList->total() }} notifikasi
                </div>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <span>Halaman {{ $notifikasiList->currentPage() }} dari {{ $notifikasiList->lastPage() }}</span>
                    <div>
                        {{ $notifikasiList->links() }}
                    </div>
                </div>
            </div>
        </div>

        <div class="bottom-info-banner">
            Notifikasi dikirim otomatis oleh sistem. Membuka notifikasi akan menandainya sebagai sudah dibaca.
        </div>

    {{-- ========================================================================= --}}
    {{-- 2. VIEW MODE: KOSONG / BELUM ADA NOTIFIKASI (Frame 10.1) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'empty')

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Notifikasi</h2>
                <p>Pantau pembaruan penugasan auditor, status pemeriksaan, dan catatan perbaikan.</p>
            </div>
            <div style="font-size: 12px; color: #6A7C70;">
                Data contoh • {{ date('d F Y') }}
            </div>
        </div>

        <!-- Top 2 Summary Cards (0) -->
        <div class="stats-grid-2">
            <div class="stat-card-notif">
                <div class="stat-notif-header">
                    <div class="stat-notif-line" style="background-color: #103F35;"></div>
                    <div class="stat-notif-title">Total notifikasi</div>
                </div>
                <div class="stat-notif-val">0</div>
                <div class="stat-notif-sub">Belum ada pembaruan</div>
            </div>

            <div class="stat-card-notif">
                <div class="stat-notif-header">
                    <div class="stat-notif-line" style="background-color: #D4AF37;"></div>
                    <div class="stat-notif-title">Belum dibaca</div>
                </div>
                <div class="stat-notif-val">0</div>
                <div class="stat-notif-sub">Belum ada pembaruan</div>
            </div>
        </div>

        <!-- Empty Main Card (Frame 10.1) -->
        <div class="card" style="padding: 0; overflow: hidden; margin-bottom: 20px;">
            <div style="padding: 18px 20px; border-bottom: 1px solid #EAEFEA;">
                <h3 style="font-size: 15px; font-weight: 700; color: #203B2E; margin: 0;">Semua notifikasi</h3>
            </div>

            <div style="padding: 70px 24px; text-align: center;">
                <div style="width: 56px; height: 56px; margin: 0 auto 18px auto; background-color: #F0F4F2; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #103F35;">
                    <img src="{{ asset('images/icon-bell.svg') }}" alt="Notifikasi" width="26" height="26">
                </div>

                <h3 style="font-size: 18px; font-weight: 700; color: #203B2E; margin-bottom: 8px;">
                    Belum ada notifikasi
                </h3>
                <p style="font-size: 12px; color: #6A7C70; max-width: 480px; margin: 0 auto 20px auto; line-height: 1.6;">
                    Pembaruan penugasan auditor, status pemeriksaan, dan catatan perbaikan<br>
                    akan muncul di sini secara otomatis.
                </p>

                <div style="background-color: #FFFDF7; border: 1px solid #FEF3C7; border-radius: 8px; padding: 12px 20px; display: inline-block; font-size: 12px; color: #92400E; max-width: 500px; line-height: 1.5; margin-bottom: 30px;">
                    Tidak perlu menambahkan notifikasi secara manual.<br>
                    Sistem akan memberi tahu Anda saat ada aktivitas pengajuan.
                </div>

                <div style="font-size: 11px; color: #6A7C70;">
                    Semua pembaruan pengajuan akan terkumpul di halaman ini.
                </div>
            </div>
        </div>

        <div class="bottom-info-banner">
            Notifikasi dikirim otomatis oleh sistem. Membuka notifikasi akan menandainya sebagai sudah dibaca.
        </div>

    {{-- ========================================================================= --}}
    {{-- 3. VIEW MODE: DETAIL NOTIFIKASI (Frame 10.2) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'detail')

        <!-- Breadcrumb -->
        <div class="breadcrumb-row">
            <a href="{{ route('admin.notifikasi') }}">Notifikasi</a>
            <span class="breadcrumb-separator">/</span>
            <span style="color: #203B2E; font-weight: 500;">Detail notifikasi</span>
        </div>

        <!-- Page Header -->
        <div class="welcome-row" style="margin-bottom: 20px;">
            <div class="welcome-text">
                <h2>Detail Notifikasi</h2>
                <p>Informasi lengkap pembaruan pengajuan sertifikasi halal.</p>
            </div>
            <a href="{{ route('admin.notifikasi') }}" class="btn-table-action" style="padding: 8px 16px; font-size: 12px; text-decoration: none;">
                ‹ Kembali ke Notifikasi
            </a>
        </div>

        <!-- Success Status Banner (Frame 10.2) -->
        <div style="background-color: #ECFDF5; border: 1px solid #D1FAE5; border-radius: 8px; padding: 12px 18px; margin-bottom: 20px;">
            <div style="font-size: 12px; font-weight: 600; color: #065F46; margin-bottom: 2px;">
                ✓ Notifikasi telah ditandai sudah dibaca
            </div>
            <div style="font-size: 11px; color: #047857;">
                Status diperbarui otomatis saat Anda membuka detail ini.
            </div>
        </div>

        <!-- Detail Card -->
        <div class="detail-card">
            <!-- Category & Status Row -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <div style="font-size: 12px; font-weight: 600; color: #6A7C70;">
                    {{ $notifikasi->kategori }}
                </div>
                <div>
                    <span class="badge-status badge-gray">
                        ✓ Sudah dibaca
                    </span>
                </div>
            </div>

            <!-- Title & Timestamp -->
            <h3 style="font-size: 20px; font-weight: 700; color: #203B2E; margin-bottom: 6px;">
                {{ $notifikasi->judul }}
            </h3>
            <div style="font-size: 12px; color: #6A7C70; margin-bottom: 24px;">
                {{ \App\Http\Controllers\NotifikasiController::formatWaktuLengkap($notifikasi->waktu_dibuat) }}
            </div>

            <!-- Letter Body -->
            <div style="font-size: 13px; color: #203B2E; line-height: 1.7; margin-bottom: 24px;">
                <p style="margin-bottom: 14px; font-weight: 600;">
                    Yth. {{ $user->nama ?? 'Admin LPH UINSA' }},
                </p>
                <p style="margin-bottom: 14px;">
                    {{ $notifikasi->isi }}
                </p>
                <p style="margin-bottom: 0;">
                    Silakan tinjau data pengajuan dan tindak lanjuti sesuai instruksi agar proses sertifikasi halal dapat berjalan lancar.
                </p>
            </div>

            <!-- Related Pengajuan Box (if available) -->
            @if (!empty($notifikasi->nomor_pengajuan))
                <div class="pengajuan-box-card">
                    <div>
                        <div style="font-size: 11px; color: #6A7C70; margin-bottom: 4px;">Nomor pengajuan</div>
                        <div style="font-size: 15px; font-weight: 700; color: #203B2E;">
                            {{ $notifikasi->nomor_pengajuan }}
                        </div>
                    </div>

                    <div style="text-align: right;">
                        <div style="font-size: 13px; font-weight: 700; color: #203B2E; margin-bottom: 2px;">
                            {{ $notifikasi->nama_usaha }}
                        </div>
                        <div style="font-size: 11px; color: #6A7C70;">
                            {{ $notifikasi->nama_produk ?? 'Produk halal' }} • {{ $notifikasi->jenis_pengajuan ?? 'Sertifikasi halal reguler' }}
                        </div>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                    <a href="{{ !empty($notifikasi->id_pengajuan) ? route('admin.pengajuan.show', $notifikasi->id_pengajuan) : route('admin.pengajuan') }}"
                       class="btn-action-primary"
                       style="background-color: #103F35; color: #FFFFFF; padding: 10px 20px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                        <span>Lihat Pengajuan</span>
                        <span>→</span>
                    </a>

                    <div style="font-size: 11px; color: #6A7C70;">
                        Dikirim otomatis oleh sistem LPH UINSA
                    </div>
                </div>
            @endif
        </div>

        <div class="bottom-info-banner" style="color: #6A7C70;">
            Notifikasi ini merupakan pembaruan sistem, bukan pesan yang dibuat secara manual.
        </div>

    {{-- ========================================================================= --}}
    {{-- 4. VIEW MODE: GAGAL DIMUAT (Frame 10.3) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'error')

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Notifikasi</h2>
                <p>Pantau pembaruan penugasan auditor, status pemeriksaan, dan catatan perbaikan.</p>
            </div>
            <div style="font-size: 12px; color: #6A7C70;">
                Data contoh • {{ date('d F Y') }}
            </div>
        </div>

        <!-- Top 2 Summary Cards (—) -->
        <div class="stats-grid-2">
            <div class="stat-card-notif">
                <div class="stat-notif-header">
                    <div class="stat-notif-line" style="background-color: #103F35;"></div>
                    <div class="stat-notif-title">Total notifikasi</div>
                </div>
                <div class="stat-notif-val" style="color: #6A7C70;">—</div>
                <div class="stat-notif-sub">Data belum tersedia</div>
            </div>

            <div class="stat-card-notif">
                <div class="stat-notif-header">
                    <div class="stat-notif-line" style="background-color: #D4AF37;"></div>
                    <div class="stat-notif-title">Belum dibaca</div>
                </div>
                <div class="stat-notif-val" style="color: #6A7C70;">—</div>
                <div class="stat-notif-sub">Data belum tersedia</div>
            </div>
        </div>

        <!-- Error Card (Frame 10.3) -->
        <div class="card" style="padding: 0; overflow: hidden; margin-bottom: 20px;">
            <div style="padding: 18px 20px; border-bottom: 1px solid #EAEFEA;">
                <h3 style="font-size: 15px; font-weight: 700; color: #203B2E; margin: 0;">Semua notifikasi</h3>
            </div>

            <div style="padding: 70px 24px; text-align: center;">
                <div style="width: 56px; height: 56px; margin: 0 auto 18px auto; background-color: #FEF2F2; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #EF4444; font-size: 26px; font-weight: 700;">
                    !
                </div>

                <h3 style="font-size: 18px; font-weight: 700; color: #203B2E; margin-bottom: 8px;">
                    Notifikasi gagal dimuat
                </h3>
                <p style="font-size: 12px; color: #6A7C70; max-width: 480px; margin: 0 auto 20px auto; line-height: 1.6;">
                    Terjadi kendala saat mengambil notifikasi.<br>
                    Periksa koneksi internet Anda, lalu coba lagi.
                </p>

                <div style="margin-bottom: 16px;">
                    <a href="{{ url()->current() }}" class="btn-action-primary" style="background-color: #103F35; color: #FFFFFF; padding: 10px 24px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block;">
                        Coba Lagi
                    </a>
                </div>

                <div style="font-size: 11px; color: #6A7C70; margin-bottom: 40px;">
                    Data notifikasi Anda tetap tersimpan.
                </div>

                <div style="font-size: 11px; color: #8C9E92;">
                    Status: Tidak dapat terhubung ke layanan notifikasi
                </div>
            </div>
        </div>

        <div class="bottom-info-banner">
            Notifikasi dikirim otomatis oleh sistem. Membuka notifikasi akan menandainya sebagai sudah dibaca.
        </div>

    {{-- ========================================================================= --}}
    {{-- 5. VIEW MODE: TIDAK DITEMUKAN --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'not_found')

        <!-- Breadcrumb -->
        <div class="breadcrumb-row">
            <a href="{{ route('admin.notifikasi') }}">Notifikasi</a>
            <span class="breadcrumb-separator">/</span>
            <span style="color: #203B2E; font-weight: 500;">Detail notifikasi</span>
        </div>

        <div class="card" style="padding: 70px 24px; text-align: center; margin-top: 20px;">
            <div style="width: 56px; height: 56px; margin: 0 auto 18px auto; background-color: #F3F4F6; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #6B7280; font-size: 24px;">
                ?
            </div>

            <h3 style="font-size: 18px; font-weight: 700; color: #203B2E; margin-bottom: 8px;">
                Notifikasi Tidak Ditemukan
            </h3>
            <p style="font-size: 12px; color: #6A7C70; max-width: 480px; margin: 0 auto 20px auto; line-height: 1.6;">
                Notifikasi yang Anda cari tidak ada atau bukan ditujukan kepada Anda.
            </p>

            <div>
                <a href="{{ route('admin.notifikasi') }}" class="btn-action-primary" style="background-color: #103F35; color: #FFFFFF; padding: 10px 22px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block;">
                    ‹ Kembali ke Notifikasi
                </a>
            </div>
        </div>

    @endif

@endsection
