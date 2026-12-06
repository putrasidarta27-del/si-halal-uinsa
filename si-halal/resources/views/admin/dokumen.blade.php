@extends('layouts.dashboard')

@section('title', 'Dokumen Pengajuan • SI-HALAL LPH UINSA')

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
    .pill-lengkap {
        background-color: #EDF5EE;
        color: #41805A;
    }
    .pill-lengkap .status-dot {
        background-color: #41805A;
    }
    .pill-belum-lengkap {
        background-color: #FAF2DE;
        color: #89661E;
    }
    .pill-belum-lengkap .status-dot {
        background-color: #89661E;
    }
    .pill-perlu-diperbarui {
        background-color: #FAF2DE;
        color: #89661E;
    }
    .pill-perlu-diperbarui .status-dot {
        background-color: #89661E;
    }
    .pill-tidak-lengkap {
        background-color: #FBEEE9;
        color: #AB715B;
    }
    .pill-tidak-lengkap .status-dot {
        background-color: #AB715B;
    }
    .pill-belum-tersedia {
        background-color: #F3F4F6;
        color: #6B7280;
    }
    .pill-belum-tersedia .status-dot {
        background-color: #6B7280;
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

    /* Detail Page Styles */
    .identity-card-clean {
        background: #FFFFFF;
        border: 1px solid var(--border-card);
        border-radius: 10px;
        padding: 18px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        flex-wrap: wrap;
        gap: 20px;
    }
    .identity-code-sm {
        font-size: 13px;
        font-weight: 600;
        color: #103F35;
    }
    .identity-name-lg {
        font-size: 16px;
        font-weight: 600;
        color: #203B2E;
        margin-top: 2px;
    }

    /* Dropzone area */
    .dropzone-box {
        border: 1.5px dashed #C5D6CE;
        background-color: #FFFFFF;
        border-radius: 8px;
        padding: 36px 20px;
        text-align: center;
        transition: all 0.2s;
        cursor: pointer;
    }
    .dropzone-box:hover {
        border-color: #103F35;
        background-color: #FBFDFB;
    }
    .dropzone-box.dragover {
        border-color: #103F35;
        background-color: #F0F7F3;
    }
    .dropzone-box.has-error {
        border-color: #EF4444;
        background-color: #FEF2F2;
    }
    .btn-pilih-berkas {
        background-color: #FFFFFF;
        border: 1px solid #D5DFD8;
        padding: 8px 18px;
        border-radius: 6px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        color: #203B2E;
        cursor: pointer;
        transition: all 0.15s;
        display: inline-block;
        margin: 10px 0 6px 0;
    }
    .btn-pilih-berkas:hover {
        background-color: #F0F4F1;
        border-color: #103F35;
    }

    /* Preview Canvas (Frame 05.7) */
    .preview-canvas {
        background-color: #EFF3F0;
        padding: 40px 20px;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        min-height: 520px;
    }
    .preview-paper {
        background-color: #FFFFFF;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        border-radius: 6px;
        width: 100%;
        max-width: 620px;
        padding: 44px 38px;
    }
</style>
@endsection

@section('content')

    {{-- ========================================================================= --}}
    {{-- 1. VIEW MODE: DAFTAR PENGAJUAN (Frame 05) --}}
    {{-- ========================================================================= --}}
    @if ($viewMode === 'index')

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Dokumen Pengajuan</h2>
                <p>Kelola dokumen persyaratan sertifikasi halal untuk setiap pengajuan.</p>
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

        <!-- Card: Daftar Pengajuan -->
        <div class="card" style="padding: 0; overflow: hidden;">
            <div class="card-header-clean" style="padding: 18px 20px 10px 20px; margin-bottom: 0;">
                <div class="card-title-group">
                    <h3>
                        Daftar Pengajuan
                        <span class="card-badge" style="background-color: #FAF2DE; color: #89661E;">
                            • {{ $statTotal }} pengajuan
                        </span>
                    </h3>
                </div>
                <div style="font-size: 10px; color: #7B8B7F;">
                    Data contoh • {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}
                </div>
            </div>

            <!-- Filter & Search Form -->
            <form action="{{ route('admin.dokumen') }}" method="GET" class="filter-bar">
                <div class="search-box">
                    <img src="{{ asset('images/icon-search.svg') }}" alt="Search" width="18" height="18">
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nomor pengajuan atau nama pelaku usaha">
                </div>

                <select name="status_kelengkapan" class="filter-select" onchange="this.form.submit()">
                    <option value="" {{ empty($statusFilter) ? 'selected' : '' }}>Semua status dokumen</option>
                    <option value="Lengkap" {{ ($statusFilter ?? '') === 'Lengkap' ? 'selected' : '' }}>Lengkap</option>
                    <option value="Belum lengkap" {{ ($statusFilter ?? '') === 'Belum lengkap' ? 'selected' : '' }}>Belum lengkap</option>
                    <option value="Perlu diperbarui" {{ ($statusFilter ?? '') === 'Perlu diperbarui' ? 'selected' : '' }}>Perlu diperbarui</option>
                    <option value="Belum tersedia" {{ ($statusFilter ?? '') === 'Belum tersedia' ? 'selected' : '' }}>Belum tersedia</option>
                </select>
            </form>

            <!-- Table -->
            <div class="table-container">
                <table class="clean-table">
                    <thead>
                        <tr>
                            <th style="padding-left: 20px; width: 180px;">Nomor Pengajuan</th>
                            <th style="width: 260px;">Nama Pelaku Usaha</th>
                            <th style="width: 170px;">Jumlah Dokumen</th>
                            <th style="width: 180px;">Status Kelengkapan</th>
                            <th style="padding-right: 20px; width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengajuanList as $p)
                            <tr>
                                <td style="padding-left: 20px;">
                                    <span class="code-reg" style="font-weight: 600; color: #103F35;">{{ $p->nomor_pengajuan }}</span>
                                </td>
                                <td class="biz-name" style="font-weight: 500; color: #203B2E;">
                                    {{ $p->nama_usaha }}
                                </td>
                                <td style="color: #4A5B50; font-size: 11px;">
                                    {{ $p->dokumen_tersedia }} / {{ $p->total_dokumen }} dokumen
                                </td>
                                <td>
                                    @php
                                        $displayStatus = $p->status_kelengkapan;
                                        if ($p->dokumen_tersedia === 0) {
                                            $displayStatus = 'Belum tersedia';
                                        } elseif ($displayStatus === 'Perlu Diperbarui') {
                                            $displayStatus = 'Perlu diperbarui';
                                        } elseif ($displayStatus === 'Belum Lengkap') {
                                            $displayStatus = 'Belum lengkap';
                                        }

                                        $pillClass = match(strtolower($displayStatus)) {
                                            'lengkap' => 'pill-lengkap',
                                            'perlu diperbarui' => 'pill-perlu-diperbarui',
                                            'tidak lengkap' => 'pill-tidak-lengkap',
                                            'belum tersedia' => 'pill-belum-tersedia',
                                            default => 'pill-belum-lengkap'
                                        };
                                    @endphp
                                    <span class="status-pill {{ $pillClass }}">
                                        <span class="status-dot"></span>
                                        <span>• {{ ucfirst($displayStatus) }}</span>
                                    </span>
                                </td>
                                <td style="padding-right: 20px;">
                                    <a href="{{ route('admin.dokumen.show', $p->id_pengajuan) }}" class="btn-table-action">
                                        Kelola Dokumen
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 36px 20px; color: #7B8B7F;">
                                    Tidak ada data pengajuan yang sesuai dengan kriteria pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar -->
            <div class="pagination-bar">
                <div>
                    Menampilkan {{ $pengajuanList->firstItem() ?? 0 }}-{{ $pengajuanList->lastItem() ?? 0 }} dari {{ $pengajuanList->total() }} pengajuan
                </div>

                @if ($pengajuanList->hasPages())
                    <div class="pagination-links">
                        @if ($pengajuanList->onFirstPage())
                            <span class="page-btn disabled">Sebelumnya</span>
                        @else
                            <a href="{{ $pengajuanList->previousPageUrl() }}" class="page-btn">Sebelumnya</a>
                        @endif

                        @foreach ($pengajuanList->getUrlRange(1, $pengajuanList->lastPage()) as $page => $url)
                            @if ($page == $pengajuanList->currentPage())
                                <span class="page-btn active">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($pengajuanList->hasMorePages())
                            <a href="{{ $pengajuanList->nextPageUrl() }}" class="page-btn">Berikutnya</a>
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

        <!-- Bottom Notice Box (Frame 05) -->
        <div class="notice-box-bottom">
            Hanya dokumen persyaratan pengajuan. Dokumen revisi hasil perbaikan dikelola terpisah.
        </div>

    {{-- ========================================================================= --}}
    {{-- 2. VIEW MODE: DETAIL DOKUMEN PENGAJUAN (Frame 05.1, 05.5, 05.6) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'show' || $viewMode === 'success')

        @php
            if (!isset($dokumenList)) {
                $dokumenList = \Illuminate\Support\Facades\DB::table('dokumen')
                    ->where('id_pengajuan', $pengajuan->id_pengajuan)
                    ->orderBy('id_dokumen', 'asc')
                    ->get();
                $countTersedia = $dokumenList->where('status_dokumen', 'Tersedia')->count();
                $countTotal = $dokumenList->count();
                $isLengkap = ($countTersedia === $countTotal && $countTotal > 0);
            }
            $isSuccess = ($viewMode === 'success' || session('action_status') || session('success'));
        @endphp

        <!-- Breadcrumb -->
        <div class="breadcrumb-row">
            <a href="{{ route('admin.dokumen') }}">Dokumen Pengajuan</a>
            <span class="breadcrumb-separator">/</span>
            <span style="color: #203B2E; font-weight: 500;">{{ $pengajuan->nomor_pengajuan }}</span>
            <span class="breadcrumb-separator">/</span>
            <span>Detail dokumen</span>
        </div>

        <!-- Success Banner (Frame 05.5) -->
        @if ($isSuccess)
            <div style="background-color: #EDF5EE; border: 1px solid #A7F3D0; color: #065F46; padding: 14px 20px; border-radius: 8px; margin-bottom: 20px; font-size: 12px; display: flex; flex-direction: column; gap: 4px;">
                <div style="font-weight: 700; font-size: 13px; color: #103F35;">{{ session('success') ? 'Pengelolaan dokumen berhasil' : 'Dokumen berhasil disimpan' }}</div>
                <div style="color: #2D6A4F; font-size: 12px;">
                    @if (session('success'))
                        {{ session('success') }}
                    @elseif (session('action_status') === 'updated')
                        {{ $dokumen->nama_file ?? 'Berkas' }} telah diperbarui untuk {{ $pengajuan->nomor_pengajuan }}.
                    @elseif (isset($dokumen->nama_file))
                        {{ $dokumen->nama_file }} telah ditambahkan ke {{ $pengajuan->nomor_pengajuan }}.
                    @else
                        Berkas persyaratan berhasil disimpan untuk {{ $pengajuan->nomor_pengajuan }}.
                    @endif
                </div>
            </div>
        @endif

        @if (session('error'))
            <div style="background-color: #FEF2F2; border: 1px solid #F87171; color: #991B1B; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 12px;">
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div style="background-color: #FEF2F2; border: 1px solid #F87171; color: #991B1B; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 12px;">
                {{ $errors->first() }}
            </div>
        @endif
        @if (session('warning'))
            <div style="background-color: #FFFBEB; border: 1px solid #FCD34D; color: #92400E; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 12px;">
                {{ session('warning') }}
            </div>
        @endif

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Detail Dokumen Pengajuan</h2>
                <p>Kelola berkas persyaratan sertifikasi halal untuk pengajuan ini.</p>
            </div>
            <div>
                <a href="{{ route('admin.dokumen') }}" class="btn-table-action" style="padding: 8px 16px; font-size: 12px;">
                    Kembali ke Daftar
                </a>
            </div>
        </div>

        <!-- Identitas Pengajuan Card -->
        @php
            $countPerluDiperbarui = $dokumenList->where('status_dokumen', 'Perlu Diperbarui')->count();
            $countBelumTersedia = $dokumenList->where('status_dokumen', 'Belum Tersedia')->count();
            $firstDocForUpload = $dokumenList->firstWhere('status_dokumen', 'Belum Tersedia') ?? $dokumenList->first();
            $uploadTargetUrl = $firstDocForUpload ? route('admin.dokumen.upload.form', [$pengajuan->id_pengajuan, $firstDocForUpload->id_dokumen]) : '#';
        @endphp

        <div class="identity-card-clean">
            <div>
                <div class="identity-code-sm">{{ $pengajuan->nomor_pengajuan }}</div>
                <div class="identity-name-lg">{{ $pelaku->nama_usaha ?? '-' }}</div>
            </div>

            <div style="text-align: right;">
                <div style="font-size: 10px; color: #7B8B7F;">Kelengkapan dokumen</div>
                <div style="font-size: 12px; font-weight: 600; color: #203B2E; margin-top: 2px;">
                    {{ $countTersedia }} dari {{ $countTotal }} tersedia
                    @if ($countPerluDiperbarui > 0)
                        <span style="color: #89661E;"> • {{ $countPerluDiperbarui }} perlu diperbarui</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Card: Dokumen Persyaratan -->
        <div class="card" style="padding: 0; overflow: hidden;">
            <div class="card-header-clean" style="padding: 20px 24px 14px 24px; margin-bottom: 0;">
                <div>
                    <h3 style="font-size: 15px; font-weight: 600; color: #203B2E;">Dokumen Persyaratan</h3>
                    <p style="font-size: 11px; color: #6A7C70; margin-top: 2px;">Berkas administrasi pengajuan, bukan revisi hasil perbaikan.</p>
                </div>
                <div style="display: flex; align-items: flex-start; gap: 8px; flex-wrap: wrap; justify-content: flex-end;">
                    <details>
                        <summary style="cursor: pointer; list-style: none; background-color: #EDF5EE; color: #103F35; padding: 9px 14px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                            Tambah Nama Dokumen
                        </summary>
                        <form method="POST" action="{{ route('admin.dokumen.add', $pengajuan->id_pengajuan) }}" style="display: flex; gap: 8px; margin-top: 8px; padding: 12px; background: #FFFFFF; border: 1px solid #DCE7DE; border-radius: 6px;">
                            @csrf
                            <input type="text" name="nama_dokumen" maxlength="150" required placeholder="Nama dokumen" aria-label="Nama dokumen baru" style="min-width: 180px; padding: 8px 10px; border: 1px solid #C9D5CB; border-radius: 5px; font-size: 12px;">
                            <button type="submit" class="btn-action-primary" style="background-color: #103F35; color: #FFFFFF; padding: 8px 12px; border: 0; border-radius: 5px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                Tambah
                            </button>
                        </form>
                    </details>
                    <a href="{{ $uploadTargetUrl }}" class="btn-action-primary" style="background-color: #103F35; color: #FFFFFF; padding: 9px 18px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block;">
                        Unggah Dokumen
                    </a>
                </div>
            </div>

            <!-- Empty State jika belum ada jenis dokumen -->
            @if ($dokumenList->isEmpty())
                <div class="table-container">
                    <table class="clean-table">
                        <thead>
                            <tr>
                                <th style="padding-left: 24px; width: 280px;">Nama Dokumen</th>
                                <th style="width: 150px;">Tanggal Unggah</th>
                                <th style="width: 140px;">Ukuran Berkas</th>
                                <th style="width: 170px;">Status Dokumen</th>
                                <th style="padding-right: 24px; width: 250px;">Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>

                <div style="padding: 60px 20px 50px 20px; text-align: center;">
                    <div style="margin-bottom: 14px;">
                        <img src="{{ asset('images/icon-folder.svg') }}" alt="Folder" width="48" height="48" style="opacity: 0.35;">
                    </div>
                    <div style="font-size: 16px; font-weight: 600; color: #203B2E; margin-bottom: 4px;">
                        Belum ada jenis dokumen
                    </div>
                    <div style="font-size: 12px; color: #6A7C70; margin-bottom: 20px;">
                        Tambahkan nama dokumen persyaratan untuk pengajuan ini.
                    </div>
                    <a href="{{ $uploadTargetUrl }}" class="btn-action-primary" style="background-color: #103F35; color: #FFFFFF; padding: 10px 22px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block;">
                        Unggah Dokumen
                    </a>
                </div>

                <div style="padding: 14px 24px; border-top: 1px solid #EDF1EA; font-size: 11px; color: #7B8B7F;">
                    0 dari {{ $countTotal }} dokumen tersedia. Unggah berkas sesuai persyaratan.
                </div>

            <!-- Tabel Dokumen jika sudah ada berkas (Frame 05.1 & 05.5) -->
            @else
                <div class="table-container">
                    <table class="clean-table">
                        <thead>
                            <tr>
                                <th style="padding-left: 24px; width: 280px;">Nama Dokumen</th>
                                <th style="width: 150px;">Tanggal Unggah</th>
                                <th style="width: 140px;">Ukuran Berkas</th>
                                <th style="width: 170px;">Status Dokumen</th>
                                <th style="padding-right: 24px; width: 250px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dokumenList as $doc)
                                <tr>
                                    <td style="padding-left: 24px;">
                                        <div style="font-size: 12px; font-weight: 600; color: #203B2E;">
                                            {{ $doc->nama_dokumen }}
                                        </div>
                                        <div style="font-size: 10px; color: #7B8B7F; margin-top: 2px;">
                                            {{ $doc->nama_file ?? 'Belum ada berkas' }}
                                        </div>
                                    </td>
                                    <td style="font-size: 11px; color: #203B2E;">
                                        {{ $doc->tanggal_unggah ? \Carbon\Carbon::parse($doc->tanggal_unggah)->isoFormat('D MMM Y') : '—' }}
                                    </td>
                                    <td style="font-size: 11px; color: #203B2E;">
                                        @if ($doc->ukuran_file)
                                            {{ $doc->ukuran_file >= 1000 ? str_replace('.', ',', round($doc->ukuran_file / 1024, 1)) . ' MB' : $doc->ukuran_file . ' KB' }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $pillClass = match($doc->status_dokumen) {
                                                'Tersedia' => 'pill-lengkap',
                                                'Perlu Diperbarui' => 'pill-perlu-diperbarui',
                                                'Tidak Lengkap' => 'pill-tidak-lengkap',
                                                default => 'pill-belum-tersedia'
                                            };
                                            $labelDocStatus = match($doc->status_dokumen) {
                                                'Tersedia' => 'Tersedia',
                                                'Perlu Diperbarui' => 'Perlu diperbarui',
                                                'Tidak Lengkap' => 'Tidak lengkap',
                                                default => 'Belum tersedia'
                                            };
                                        @endphp
                                        <span class="status-pill {{ $pillClass }}">
                                            <span class="status-dot"></span>
                                            <span>• {{ $labelDocStatus }}</span>
                                        </span>
                                    </td>
                                    <td style="padding-right: 24px;">
                                        <div style="display: flex; align-items: flex-start; flex-wrap: wrap; gap: 8px;">
                                            @if ($doc->status_dokumen === 'Belum Tersedia')
                                                <a href="{{ route('admin.dokumen.upload.form', [$pengajuan->id_pengajuan, $doc->id_dokumen]) }}" class="btn-table-action">
                                                    Unggah Dokumen
                                                </a>
                                            @elseif ($doc->status_dokumen === 'Perlu Diperbarui')
                                                <a href="{{ route('admin.dokumen.preview', $doc->id_dokumen) }}" class="btn-table-action">
                                                    Lihat Dokumen
                                                </a>
                                                <a href="{{ route('admin.dokumen.update.form', [$pengajuan->id_pengajuan, $doc->id_dokumen]) }}" class="btn-table-action">
                                                    Perbarui Dokumen
                                                </a>
                                            @else
                                                <a href="{{ route('admin.dokumen.preview', $doc->id_dokumen) }}" class="btn-table-action">
                                                    Lihat Dokumen
                                                </a>
                                            @endif
                                            <details>
                                                <summary class="btn-table-action" style="cursor: pointer; list-style: none;">
                                                    Ubah Nama
                                                </summary>
                                                <form method="POST" action="{{ route('admin.dokumen.rename', [$pengajuan->id_pengajuan, $doc->id_dokumen]) }}" style="display: flex; gap: 6px; margin-top: 6px; padding: 8px; background: #FFFFFF; border: 1px solid #DCE7DE; border-radius: 6px;">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="text" name="nama_dokumen" value="{{ $doc->nama_dokumen }}" maxlength="150" required aria-label="Nama dokumen" style="min-width: 150px; padding: 7px 8px; border: 1px solid #C9D5CB; border-radius: 5px; font-size: 11px;">
                                                    <button type="submit" class="btn-table-action" style="cursor: pointer;">
                                                        Simpan
                                                    </button>
                                                </form>
                                            </details>
                                            <form method="POST" action="{{ route('admin.dokumen.delete', [$pengajuan->id_pengajuan, $doc->id_dokumen]) }}" onsubmit="return confirm('Hapus dokumen ini dari pengajuan?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-table-action" style="cursor: pointer; color: #B42318;">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @php
                    $missingDocs = $dokumenList->where('status_dokumen', 'Belum Tersedia');
                    $revisiDocs = $dokumenList->where('status_dokumen', 'Perlu Diperbarui');

                    $summaryNotes = [];
                    if ($missingDocs->isNotEmpty()) {
                        $shortNames = $missingDocs->pluck('nama_dokumen')->map(function($n) {
                            return str_replace(['Manual Sistem Jaminan Produk Halal', 'Penetapan Penyelia Halal', 'Identitas Penanggung Jawab (KTP)', 'Nomor Induk Berusaha (NIB)'], ['Manual SJPH', 'Penyelia Halal', 'KTP', 'NIB'], $n);
                        })->toArray();
                        $summaryNotes[] = 'Lengkapi ' . implode(', ', $shortNames);
                    }
                    if ($revisiDocs->isNotEmpty()) {
                        $shortRevisi = $revisiDocs->pluck('nama_dokumen')->map(function($n) {
                            return str_replace(['Manual Sistem Jaminan Produk Halal', 'Penetapan Penyelia Halal', 'Identitas Penanggung Jawab (KTP)', 'Nomor Induk Berusaha (NIB)'], ['Manual SJPH', 'Penyelia Halal', 'KTP', 'NIB'], $n);
                        })->toArray();
                        $prefix = $missingDocs->isNotEmpty() ? 'dan perbarui ' : '';
                        $suffix = $missingDocs->isNotEmpty() ? '' : ' masih perlu diperbarui';
                        $summaryNotes[] = $prefix . implode(', ', $shortRevisi) . $suffix;
                    }
                @endphp
                <div style="padding: 14px 24px; border-top: 1px solid #EDF1EA; font-size: 11px; color: #7B8B7F;">
                    {{ $countTersedia }} dokumen tersedia.@if(!empty($summaryNotes)) {{ implode(' ', $summaryNotes) }}.@endif
                </div>
            @endif
        </div>

    {{-- ========================================================================= --}}
    {{-- 3. VIEW MODE: UNGGAH DOKUMEN (Frame 05.2, 05.3) & PERBARUI DOKUMEN (Frame 05.4) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'upload' || $viewMode === 'edit')

        <!-- Breadcrumb -->
        <div class="breadcrumb-row">
            <a href="{{ route('admin.dokumen') }}">Dokumen Pengajuan</a>
            <span class="breadcrumb-separator">/</span>
            <a href="{{ route('admin.dokumen.show', $pengajuan->id_pengajuan) }}">{{ $pengajuan->nomor_pengajuan }}</a>
            <span class="breadcrumb-separator">/</span>
            <span>{{ $isUpdate ? 'Perbarui dokumen' : 'Unggah dokumen' }}</span>
        </div>

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>{{ $isUpdate ? 'Perbarui Dokumen' : 'Unggah Dokumen' }}</h2>
                <p>{{ $isUpdate ? 'Ganti berkas persyaratan yang perlu diperbarui.' : 'Tambahkan berkas persyaratan pada pengajuan yang dipilih.' }}</p>
            </div>
            <div>
                <a href="{{ route('admin.dokumen.show', $pengajuan->id_pengajuan) }}" class="btn-table-action" style="padding: 8px 16px; font-size: 12px;">
                    Kembali ke Detail
                </a>
            </div>
        </div>

        <div class="card" style="padding: 24px;">
            <!-- Top Summary Box -->
            <div style="background-color: #F8FAF9; border: 1px solid #E3EAE5; border-radius: 8px; padding: 14px 18px; margin-bottom: 24px;">
                <div style="font-size: 12px; font-weight: 600; color: #103F35;">{{ $pengajuan->nomor_pengajuan }}</div>
                <div style="font-size: 15px; font-weight: 600; color: #203B2E; margin-top: 2px;">{{ $pelaku->nama_usaha }}</div>
            </div>

            <form id="doc_form" action="{{ $isUpdate ? route('admin.dokumen.update', $dokumen->id_dokumen) : route('admin.dokumen.upload', $dokumen->id_dokumen) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Nama Dokumen Input -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 11px; font-weight: 600; color: #203B2E; margin-bottom: 6px;">
                        Nama Dokumen *
                    </label>
                    <select id="select_nama_dokumen" name="nama_dokumen" class="form-select" style="width: 100%; height: 42px; border: 1px solid #D5DFD8; border-radius: 7px; padding: 0 14px; font-size: 12px; color: #203B2E;" onchange="handleDocSelectChange(this)">
                        @php
                            $allDocs = \Illuminate\Support\Facades\DB::table('dokumen')->where('id_pengajuan', $pengajuan->id_pengajuan)->get();
                        @endphp
                        @foreach ($allDocs as $d)
                            <option value="{{ $d->id_dokumen }}" data-url-upload="{{ route('admin.dokumen.upload.form', [$pengajuan->id_pengajuan, $d->id_dokumen]) }}" data-url-update="{{ route('admin.dokumen.update.form', [$pengajuan->id_pengajuan, $d->id_dokumen]) }}" {{ $d->id_dokumen == $dokumen->id_dokumen ? 'selected' : '' }}>
                                {{ $d->nama_dokumen }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Box Dokumen Saat Ini (Frame 05.4 Perbarui Dokumen) -->
                @if ($isUpdate)
                    <div style="background-color: #FAF2DE; border: 1px solid #F5E6BF; border-radius: 7px; padding: 12px 18px; margin-bottom: 20px;">
                        <div style="font-size: 12px; font-weight: 600; color: #89661E;">
                            Dokumen saat ini: {{ $dokumen->nama_file ?? 'manual_sjph.pdf' }} • {{ $dokumen->ukuran_file >= 1000 ? str_replace('.', ',', round($dokumen->ukuran_file / 1024, 1)) . ' MB' : ($dokumen->ukuran_file ? $dokumen->ukuran_file . ' KB' : '2,4 MB') }}
                        </div>
                        <div style="font-size: 10px; color: #A68032; margin-top: 3px;">
                            Diunggah {{ $dokumen->tanggal_unggah ? \Carbon\Carbon::parse($dokumen->tanggal_unggah)->isoFormat('D MMM Y') : '19 Nov 2026' }} • {{ strtolower($dokumen->status_dokumen) }}
                        </div>
                    </div>
                @endif

                <!-- Berkas Pengganti / Berkas Dokumen -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 11px; font-weight: 600; color: #203B2E; margin-bottom: 6px;">
                        {{ $isUpdate ? 'Berkas Pengganti *' : 'Berkas Dokumen *' }}
                    </label>

                    <!-- Dropzone -->
                    <div id="dropzone_container" class="dropzone-box" onclick="triggerFileInput()">
                        <div style="margin-bottom: 8px;">
                            <img src="{{ asset('images/icon-folder.svg') }}" alt="Folder" width="36" height="36" style="opacity: 0.5;">
                        </div>
                        <div style="font-size: 13px; font-weight: 500; color: #203B2E;">
                            Pilih berkas atau tarik dan letakkan di sini
                        </div>
                        <div>
                            <button type="button" class="btn-pilih-berkas">Pilih Berkas</button>
                        </div>
                        <div style="font-size: 10px; color: #7B8B7F;">
                            PDF, JPG, JPEG, atau PNG • Maksimal 5 MB per berkas
                        </div>
                        <input type="file" id="file_dokumen_input" name="file_dokumen" accept=".pdf,.jpg,.jpeg,.png" style="display: none;" onchange="handleFileSelected(this)">
                    </div>

                    <!-- Selected File Bar (Valid - Frame 05.4) -->
                    <div id="selected_file_bar" style="display: none; margin-top: 12px; background-color: #F8FAF9; border: 1px solid #E3EAE5; border-radius: 7px; padding: 12px 18px; align-items: center; justify-content: space-between;">
                        <div>
                            <span id="file_name_display" style="font-size: 12px; font-weight: 600; color: #203B2E;"></span>
                            <span id="file_meta_display" style="font-size: 11px; color: #6A7C70; margin-left: 6px;"></span>
                        </div>
                        <button type="button" class="btn-table-action" onclick="triggerFileInput()">Ganti Berkas</button>
                    </div>

                    <!-- Selected File Bar (Invalid - Frame 05.3) -->
                    <div id="error_file_bar" style="display: none; margin-top: 12px; background-color: #FEF2F2; border: 1px solid #FCA5A5; border-radius: 7px; padding: 12px 18px; align-items: center; justify-content: space-between;">
                        <div>
                            <span id="error_file_name_display" style="font-size: 12px; font-weight: 600; color: #B91C1C;"></span>
                            <span id="error_file_meta_display" style="font-size: 11px; color: #DC2626; margin-left: 6px;"></span>
                        </div>
                        <button type="button" class="btn-table-action" onclick="triggerFileInput()">Ganti Berkas</button>
                    </div>

                    <!-- Red Alert Box Validasi Format/Ukuran (Frame 05.3) -->
                    <div id="validation_alert_box" style="display: {{ $errors->has('file_dokumen') ? 'block' : 'none' }}; margin-top: 12px; background-color: #FEF2F2; border: 1px solid #FCA5A5; border-radius: 7px; padding: 14px 18px; color: #991B1B;">
                        <div style="font-size: 12px; font-weight: 600; margin-bottom: 6px;">
                            Berkas belum dapat disimpan
                        </div>
                        <ul id="validation_error_list" style="margin: 0; padding-left: 18px; font-size: 11px; line-height: 1.6;">
                            @if ($errors->has('file_dokumen'))
                                @foreach ($errors->get('file_dokumen') as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            @endif
                        </ul>
                    </div>

                    <div style="font-size: 10px; color: #7B8B7F; margin-top: 8px;">
                        {{ $isUpdate ? 'Berkas baru akan menggantikan dokumen persyaratan sebelumnya.' : 'Pastikan berkas jelas, terbaca, dan sesuai jenis dokumen yang dipilih.' }}
                    </div>
                </div>

                <input type="hidden" name="status_dokumen" value="Tersedia">

                <!-- Form Actions -->
                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 12px; margin-top: 24px; padding-top: 16px; border-top: 1px solid #EDF1EA;">
                    <a href="{{ route('admin.dokumen.show', $pengajuan->id_pengajuan) }}" class="btn-table-action" style="padding: 10px 22px; font-size: 12px;">
                        Batal
                    </a>
                    <button type="submit" id="submit_doc_btn" class="btn-action-primary" style="background-color: #E3EAE5; color: #7B8B7F; padding: 10px 24px; border-radius: 6px; font-size: 12px; font-weight: 600; border: none; cursor: not-allowed;" disabled>
                        {{ $isUpdate ? 'Simpan Perubahan' : 'Simpan Dokumen' }}
                    </button>
                </div>
            </form>
        </div>

        <div class="notice-box-bottom">
            Dokumen persyaratan pengajuan terpisah dari dokumen revisi hasil perbaikan.
        </div>

    {{-- ========================================================================= --}}
    {{-- 4. VIEW MODE: PRATINJAU DOKUMEN (Frame 05.7) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'preview')

        <!-- Breadcrumb -->
        <div class="breadcrumb-row">
            <a href="{{ route('admin.dokumen') }}">Dokumen Pengajuan</a>
            <span class="breadcrumb-separator">/</span>
            <a href="{{ route('admin.dokumen.show', $pengajuan->id_pengajuan) }}">{{ $pengajuan->nomor_pengajuan }}</a>
            <span class="breadcrumb-separator">/</span>
            <span>Pratinjau dokumen</span>
        </div>

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Pratinjau Dokumen</h2>
                <p>{{ $pengajuan->nomor_pengajuan }} • {{ $pelaku->nama_usaha }}</p>
            </div>
            <div>
                <a href="{{ route('admin.dokumen.show', $pengajuan->id_pengajuan) }}" class="btn-table-action" style="padding: 8px 16px; font-size: 12px;">
                    Kembali ke Detail
                </a>
            </div>
        </div>

        <!-- Document Preview Container Card -->
        <div class="card" style="padding: 0; overflow: hidden;">
            <!-- Document Meta Header Strip -->
            <div style="background-color: #FFFFFF; border-bottom: 1px solid #E3EAE5; padding: 18px 24px; display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <div style="font-size: 14px; font-weight: 600; color: #203B2E;">
                        {{ $dokumen->nama_dokumen }}
                    </div>
                    <div style="font-size: 11px; color: #7B8B7F; margin-top: 2px;">
                        {{ $dokumen->nama_file ?? 'nib_berkah_pangan.pdf' }} • {{ strtoupper(pathinfo($dokumen->nama_file ?? 'pdf', PATHINFO_EXTENSION) ?: 'PDF') }} • {{ $dokumen->ukuran_file >= 1000 ? str_replace('.', ',', round($dokumen->ukuran_file / 1024, 1)) . ' MB' : ($dokumen->ukuran_file ? $dokumen->ukuran_file . ' KB' : '1,2 MB') }} • Diunggah {{ $dokumen->tanggal_unggah ? \Carbon\Carbon::parse($dokumen->tanggal_unggah)->isoFormat('D MMM Y') : '20 Nov 2026' }}
                    </div>
                </div>
                <div style="font-size: 11px; color: #7B8B7F;">
                    Halaman 1 dari 1
                </div>
            </div>

            <!-- Preview Canvas (Frame 05.7) -->
            <div class="preview-canvas">
                <div class="preview-paper">
                    <div style="font-size: 10px; font-weight: 700; color: #997323; letter-spacing: 0.05em; margin-bottom: 20px;">
                        CONTOH DOKUMEN • DATA DUMMY
                    </div>

                    <div style="font-size: 18px; font-weight: 700; color: #103F35; margin-bottom: 6px;">
                        {{ strtoupper($dokumen->nama_dokumen) }}
                    </div>

                    <div style="font-size: 16px; font-weight: 600; color: #203B2E; margin-bottom: 30px;">
                        {{ $pelaku->nib ?? '9120104567890' }}
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 30px;">
                        <div>
                            <div style="font-size: 10px; color: #7B8B7F;">Nama Pelaku Usaha</div>
                            <div style="font-size: 12px; font-weight: 600; color: #203B2E; margin-top: 2px;">{{ $pelaku->nama_usaha }}</div>
                        </div>

                        <div>
                            <div style="font-size: 10px; color: #7B8B7F;">Penanggung Jawab</div>
                            <div style="font-size: 12px; font-weight: 600; color: #203B2E; margin-top: 2px;">{{ $pelaku->nama_penanggung_jawab ?? 'Ahmad Fauzi' }}</div>
                        </div>

                        <div>
                            <div style="font-size: 10px; color: #7B8B7F;">Alamat Usaha</div>
                            <div style="font-size: 12px; font-weight: 600; color: #203B2E; margin-top: 2px;">{{ $pelaku->alamat ?? 'Jl. Jemursari No. 46, Wonocolo, Surabaya' }}</div>
                        </div>

                        <div>
                            <div style="font-size: 10px; color: #7B8B7F;">Kegiatan Usaha</div>
                            <div style="font-size: 12px; font-weight: 600; color: #203B2E; margin-top: 2px;">{{ $pelaku->jenis_usaha ?? 'Produksi makanan olahan' }}</div>
                        </div>
                    </div>

                    <div style="border-top: 1px solid #EDF1EE; padding-top: 20px; font-size: 10px; color: #869287;">
                        Ilustrasi berkas untuk pratinjau persyaratan. Bukan dokumen perizinan resmi.
                    </div>
                </div>
            </div>
        </div>

    @endif

@endsection

@section('extra-js')
<script>
    function triggerFileInput() {
        const fileInput = document.getElementById('file_dokumen_input');
        if (fileInput) fileInput.click();
    }

    function handleDocSelectChange(selectEl) {
        const selectedOpt = selectEl.options[selectEl.selectedIndex];
        const isUpdate = {{ ($viewMode ?? '') === 'edit' ? 'true' : 'false' }};
        const targetUrl = isUpdate ? selectedOpt.getAttribute('data-url-update') : selectedOpt.getAttribute('data-url-upload');
        if (targetUrl) {
            window.location.href = targetUrl;
        }
    }

    // Drag and drop event listeners
    document.addEventListener('DOMContentLoaded', function () {
        const dropzone = document.getElementById('dropzone_container');
        if (dropzone) {
            ['dragenter', 'dragover'].forEach(eventName => {
                dropzone.addEventListener(eventName, function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.add('dragover');
                }, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropzone.addEventListener(eventName, function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.remove('dragover');
                }, false);
            });

            dropzone.addEventListener('drop', function (e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                if (files && files.length > 0) {
                    const fileInput = document.getElementById('file_dokumen_input');
                    fileInput.files = files;
                    handleFileSelected(fileInput);
                }
            }, false);
        }
    });

    function handleFileSelected(input) {
        if (!input.files || input.files.length === 0) return;

        const file = input.files[0];
        const fileName = file.name;
        const fileSizeMb = (file.size / (1024 * 1024)).toFixed(1);
        const ext = fileName.split('.').pop().toLowerCase();
        const validExtensions = ['pdf', 'jpg', 'jpeg', 'png'];

        const dropzone = document.getElementById('dropzone_container');
        const selectedBar = document.getElementById('selected_file_bar');
        const errorBar = document.getElementById('error_file_bar');
        const validationBox = document.getElementById('validation_alert_box');
        const errorList = document.getElementById('validation_error_list');
        const submitBtn = document.getElementById('submit_doc_btn');

        let errors = [];

        // Validasi format/ekstensi
        if (!validExtensions.includes(ext)) {
            errors.push('• Format .' + ext + ' tidak didukung. Gunakan PDF, JPG, JPEG, atau PNG.');
        }

        // Validasi ukuran berkas (maksimal 5 MB)
        if (file.size > 5 * 1024 * 1024) {
            errors.push('• Ukuran ' + fileSizeMb.replace('.', ',') + ' MB melebihi batas 5 MB. Pilih berkas yang lebih kecil.');
        }

        if (errors.length > 0) {
            // Tampilan ERROR sesuai Frame 05.3
            if (dropzone) dropzone.classList.add('has-error');
            if (selectedBar) selectedBar.style.display = 'none';

            if (errorBar) {
                errorBar.style.display = 'flex';
                document.getElementById('error_file_name_display').textContent = fileName;
                document.getElementById('error_file_meta_display').textContent = fileSizeMb.replace('.', ',') + ' MB • Berkas tidak dapat digunakan';
            }

            if (validationBox && errorList) {
                validationBox.style.display = 'block';
                errorList.innerHTML = '';
                errors.forEach(function (msg) {
                    const li = document.createElement('li');
                    li.textContent = msg;
                    errorList.appendChild(li);
                });
            }

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.style.backgroundColor = '#E3EAE5';
                submitBtn.style.color = '#7B8B7F';
                submitBtn.style.cursor = 'not-allowed';
            }
        } else {
            // Tampilan VALID sesuai Frame 05.4
            if (dropzone) dropzone.classList.remove('has-error');
            if (errorBar) errorBar.style.display = 'none';
            if (validationBox) validationBox.style.display = 'none';

            if (selectedBar) {
                selectedBar.style.display = 'flex';
                document.getElementById('file_name_display').textContent = fileName;
                document.getElementById('file_meta_display').textContent = fileSizeMb.replace('.', ',') + ' MB • Siap disimpan';
            }

            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.style.backgroundColor = '#103F35';
                submitBtn.style.color = '#FFFFFF';
                submitBtn.style.cursor = 'pointer';
            }
        }
    }
</script>
@endsection
