@extends('layouts.dashboard')

@section('title', 'Data Administrasi • SI-HALAL LPH UINSA')

@section('extra-css')
<style>
    /* Form & Input Styles */
    .form-group-custom {
        margin-bottom: 20px;
    }
    .form-label-custom {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #203B2E;
        margin-bottom: 6px;
    }
    .form-input-custom {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #E3EAE5;
        border-radius: 8px;
        font-size: 13px;
        color: #203B2E;
        background-color: #FFFFFF;
        outline: none;
        transition: border-color 0.2s ease;
    }
    .form-input-custom:focus {
        border-color: #103F35;
    }
    .form-input-custom.is-invalid {
        border-color: #E02424;
    }
    .form-textarea-custom {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #E3EAE5;
        border-radius: 8px;
        font-size: 13px;
        color: #203B2E;
        background-color: #FFFFFF;
        outline: none;
        resize: vertical;
        min-height: 110px;
        transition: border-color 0.2s ease;
    }
    .form-textarea-custom:focus {
        border-color: #103F35;
    }
    .form-textarea-custom.is-invalid {
        border-color: #E02424;
    }
    .form-error-msg {
        font-size: 11px;
        color: #E02424;
        margin-top: 5px;
    }
    .form-helper-msg {
        font-size: 11px;
        color: #6A7C70;
        margin-top: 5px;
    }

    /* Action Buttons Row */
    .form-actions-row {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        margin-top: 28px;
    }
    .btn-batal {
        padding: 9px 22px;
        background-color: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        color: #203B2E;
        text-decoration: none;
        cursor: pointer;
    }
    .btn-batal:hover {
        background-color: #F8FAF9;
    }
    .btn-simpan {
        padding: 9px 24px;
        background-color: #103F35;
        border: 1px solid #103F35;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        color: #FFFFFF;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }
    .btn-simpan:hover {
        background-color: #0c3028;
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
    {{-- 1. VIEW MODE: DAFTAR DATA ADMINISTRASI (Frame 12, Frame 12.1, 12.4, 12.5) --}}
    {{-- ========================================================================= --}}
    @if ($viewMode === 'index')

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Data Administrasi Pendukung Laporan</h2>
                <p>Kelola data administrasi pendukung untuk kebutuhan penyusunan laporan pemeriksaan halal.</p>
            </div>
        </div>

        <!-- Success Alert Banners (Frame 12.4 & 12.5) -->
        @if(session('success_title'))
            <div style="background-color: #ECFDF5; border: 1px solid #D1FAE5; border-radius: 8px; padding: 14px 18px; margin-bottom: 20px;">
                <div style="font-size: 13px; font-weight: 700; color: #065F46; margin-bottom: 2px;">
                    {{ session('success_title') }}
                </div>
                <div style="font-size: 12px; color: #047857;">
                    {{ session('success_subtitle') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger" style="background-color: #FDE8E8; color: #9B1C1C; border: 1px solid #F8B4B4; border-radius: 8px; padding: 12px 16px; margin-bottom: 20px; font-size: 13px;">
                {{ session('error') }}
            </div>
        @endif

        <!-- Main Card -->
        <div class="card" style="margin-bottom: 24px;">
            <!-- Search & Action Header -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 14px;">
                <form method="GET" action="{{ route('admin.administrasi') }}" style="flex: 1; max-width: 480px; margin: 0;">
                    <div style="position: relative;">
                        <span style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); display: flex; align-items: center;">
                            <img src="{{ asset('images/icon-search.svg') }}" alt="Cari" width="15" height="15">
                        </span>
                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Cari nama atau informasi data..."
                               style="width: 100%; padding: 10px 14px 10px 38px; border: 1px solid #E3EAE5; border-radius: 6px; font-size: 12px; color: #203B2E; outline: none; background: #FFFFFF;">
                    </div>
                </form>

                <a href="{{ route('admin.administrasi.create') }}"
                   class="btn-action-primary"
                   style="background-color: #103F35; color: #FFFFFF; padding: 10px 20px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <span>Tambah Data</span>
                </a>
            </div>

            <!-- Table -->
            <div style="overflow-x: auto;">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No.</th>
                            <th style="width: 250px;">Nama / Jenis Data</th>
                            <th>Informasi Data</th>
                            <th style="width: 160px;">Tanggal Diperbarui</th>
                            <th style="width: 90px; text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dataList as $index => $item)
                            <tr>
                                <td style="color: #6A7C70; font-size: 12px;">
                                    {{ $dataList->firstItem() + $index }}
                                </td>
                                <td style="font-weight: 600; color: #203B2E;">
                                    {{ $item->jenis_data }}
                                </td>
                                <td style="color: #203B2E; font-size: 12px;">
                                    {{ $item->informasi_data }}
                                </td>
                                <td style="color: #6A7C70; font-size: 12px;">
                                    {{ \App\Http\Controllers\DataAdministrasiController::formatTanggalSingkat($item->tanggal_diperbarui) }}
                                </td>
                                <td style="text-align: right;">
                                    <a href="{{ route('admin.administrasi.edit', $item->id_data_admin) }}"
                                       class="btn-table-action"
                                       style="padding: 5px 16px; font-size: 11px; text-decoration: none;">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <!-- Empty State Table (Frame 12.1) -->
                            <tr>
                                <td colspan="5" style="padding: 70px 24px; text-align: center;">
                                    <h3 style="font-size: 18px; font-weight: 700; color: #203B2E; margin-bottom: 8px;">
                                        Belum ada data administrasi
                                    </h3>
                                    <p style="font-size: 12px; color: #6A7C70; max-width: 480px; margin: 0 auto 20px auto; line-height: 1.6;">
                                        Tambahkan data administrasi pendukung untuk kebutuhan laporan pemeriksaan.
                                    </p>
                                    <div>
                                        <a href="{{ route('admin.administrasi.create') }}"
                                           class="btn-action-primary"
                                           style="background-color: #103F35; color: #FFFFFF; padding: 10px 22px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block;">
                                            Tambah Data
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer -->
            <div style="margin-top: 20px; font-size: 12px; color: #6A7C70;">
                Menampilkan {{ $totalItems }} data administrasi.
            </div>
        </div>

        <div class="bottom-info-banner">
            @if ($totalItems === 0)
                Data administrasi yang ditambahkan akan ditampilkan pada daftar ini.
            @else
                Data administrasi dikelola oleh Admin LPH untuk melengkapi laporan pemeriksaan.
            @endif
        </div>

    {{-- ========================================================================= --}}
    {{-- 2. VIEW MODE: TAMBAH DATA ADMINISTRASI (Frame 12.2) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'create')

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Data Administrasi Pendukung Laporan</h2>
                <p>Tambahkan data administrasi pendukung untuk melengkapi laporan pemeriksaan halal.</p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="card" style="margin-bottom: 20px; padding: 28px 32px;">
            <div style="margin-bottom: 22px;">
                <h3 style="font-size: 16px; font-weight: 700; color: #203B2E; margin-bottom: 4px;">
                    Tambah Data Administrasi
                </h3>
                <p style="font-size: 11px; color: #6A7C70; margin: 0;">
                    Isian bertanda * wajib diisi.
                </p>
            </div>

            <!-- Validation Error Alert (Frame 12.2) -->
            @if ($errors->any())
                <div style="background-color: #FEF2F2; border: 1px solid #FEE2E2; border-radius: 6px; padding: 12px 16px; margin-bottom: 24px; color: #DC2626; font-size: 12px;">
                    Data belum dapat disimpan. Periksa kembali isian wajib di bawah ini.
                </div>
            @endif

            <form method="POST" action="{{ route('admin.administrasi.store') }}">
                @csrf

                <!-- Nama / Jenis Data -->
                <div class="form-group-custom">
                    <label class="form-label-custom">Nama / Jenis Data *</label>
                    <input type="text"
                           name="jenis_data"
                           value="{{ old('jenis_data') }}"
                           placeholder="Masukkan nama atau jenis data"
                           class="form-input-custom {{ $errors->has('jenis_data') ? 'is-invalid' : '' }}">
                    @if ($errors->has('jenis_data'))
                        <div class="form-error-msg">{{ $errors->first('jenis_data') }}</div>
                    @endif
                </div>

                <!-- Informasi Data -->
                <div class="form-group-custom">
                    <label class="form-label-custom">Informasi Data *</label>
                    <textarea name="informasi_data"
                              placeholder="Masukkan informasi data"
                              class="form-textarea-custom {{ $errors->has('informasi_data') ? 'is-invalid' : '' }}">{{ old('informasi_data') }}</textarea>
                    @if ($errors->has('informasi_data'))
                        <div class="form-error-msg">{{ $errors->first('informasi_data') }}</div>
                    @else
                        <div class="form-helper-msg">Masukkan informasi yang akan digunakan sebagai data pendukung laporan.</div>
                    @endif
                </div>

                <!-- Action Buttons -->
                <div class="form-actions-row">
                    <a href="{{ route('admin.administrasi') }}" class="btn-batal">
                        Batal
                    </a>
                    <button type="submit" class="btn-simpan">
                        Simpan
                    </button>
                </div>
            </form>
        </div>

        <div class="bottom-info-banner">
            Perubahan tersimpan setelah Anda memilih Simpan. Batal tidak menyimpan perubahan.
        </div>

    {{-- ========================================================================= --}}
    {{-- 3. VIEW MODE: EDIT DATA ADMINISTRASI (Frame 12.3) --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'edit')

        <!-- Page Header -->
        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Data Administrasi Pendukung Laporan</h2>
                <p>Perbarui informasi administrasi yang digunakan dalam laporan pemeriksaan halal.</p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="card" style="margin-bottom: 20px; padding: 28px 32px;">
            <div style="margin-bottom: 22px;">
                <h3 style="font-size: 16px; font-weight: 700; color: #203B2E; margin-bottom: 4px;">
                    Edit Data Administrasi
                </h3>
                <p style="font-size: 11px; color: #6A7C70; margin: 0;">
                    Isian bertanda * wajib diisi.
                </p>
            </div>

            @if ($errors->any())
                <div style="background-color: #FEF2F2; border: 1px solid #FEE2E2; border-radius: 6px; padding: 12px 16px; margin-bottom: 24px; color: #DC2626; font-size: 12px;">
                    Data belum dapat disimpan. Periksa kembali isian wajib di bawah ini.
                </div>
            @endif

            <form method="POST" action="{{ route('admin.administrasi.update', $dataAdmin->id_data_admin) }}">
                @csrf
                @method('PUT')

                <!-- Nama / Jenis Data -->
                <div class="form-group-custom">
                    <label class="form-label-custom">Nama / Jenis Data *</label>
                    <input type="text"
                           name="jenis_data"
                           value="{{ old('jenis_data', $dataAdmin->jenis_data) }}"
                           placeholder="Masukkan nama atau jenis data"
                           class="form-input-custom {{ $errors->has('jenis_data') ? 'is-invalid' : '' }}">
                    @if ($errors->has('jenis_data'))
                        <div class="form-error-msg">{{ $errors->first('jenis_data') }}</div>
                    @endif
                </div>

                <!-- Informasi Data -->
                <div class="form-group-custom">
                    <label class="form-label-custom">Informasi Data *</label>
                    <textarea name="informasi_data"
                              placeholder="Masukkan informasi data"
                              class="form-textarea-custom {{ $errors->has('informasi_data') ? 'is-invalid' : '' }}">{{ old('informasi_data', $dataAdmin->informasi_data) }}</textarea>
                    @if ($errors->has('informasi_data'))
                        <div class="form-error-msg">{{ $errors->first('informasi_data') }}</div>
                    @else
                        <div class="form-helper-msg">Masukkan informasi yang akan digunakan sebagai data pendukung laporan.</div>
                    @endif
                </div>

                <!-- Action Buttons -->
                <div class="form-actions-row">
                    <a href="{{ route('admin.administrasi') }}" class="btn-batal">
                        Batal
                    </a>
                    <button type="submit" class="btn-simpan">
                        Simpan
                    </button>
                </div>
            </form>
        </div>

        <div class="bottom-info-banner">
            Perubahan tersimpan setelah Anda memilih Simpan. Batal tidak menyimpan perubahan.
        </div>

    {{-- ========================================================================= --}}
    {{-- 4. VIEW MODE: TIDAK DITEMUKAN / ERROR --}}
    {{-- ========================================================================= --}}
    @elseif ($viewMode === 'not_found' || $viewMode === 'error')

        <div class="welcome-row">
            <div class="welcome-text">
                <h2>Data Administrasi Pendukung Laporan</h2>
                <p>Kelola data administrasi pendukung untuk kebutuhan penyusunan laporan pemeriksaan halal.</p>
            </div>
        </div>

        <div class="card" style="padding: 70px 24px; text-align: center; margin-top: 20px;">
            <div style="width: 56px; height: 56px; margin: 0 auto 18px auto; background-color: #F3F4F6; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #6B7280; font-size: 24px;">
                ?
            </div>

            <h3 style="font-size: 18px; font-weight: 700; color: #203B2E; margin-bottom: 8px;">
                {{ $viewMode === 'not_found' ? 'Data Administrasi Tidak Ditemukan' : 'Gagal Memuat Data Administrasi' }}
            </h3>
            <p style="font-size: 12px; color: #6A7C70; max-width: 480px; margin: 0 auto 20px auto; line-height: 1.6;">
                {{ $viewMode === 'not_found' ? 'Data administrasi yang Anda tuju tidak ditemukan dalam sistem.' : ($errorMessage ?? 'Terjadi kendala saat memuat data.') }}
            </p>

            <div>
                <a href="{{ route('admin.administrasi') }}" class="btn-action-primary" style="background-color: #103F35; color: #FFFFFF; padding: 10px 22px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block;">
                    ‹ Kembali ke Daftar
                </a>
            </div>
        </div>

    @endif

@endsection
