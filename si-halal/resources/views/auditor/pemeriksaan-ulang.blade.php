@extends('layouts.dashboard')

@section('title', 'Pemeriksaan Ulang • SI-HALAL LPH UINSA')

@section('extra-css')
<style>
    /* Breadcrumbs */
    .breadcrumb-row {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        color: #6A7C70;
        margin-bottom: 12px;
    }
    .breadcrumb-row a {
        color: #203B2E;
        text-decoration: none;
        font-weight: 500;
    }
    .breadcrumb-row a:hover {
        color: #103F35;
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
        margin-bottom: 16px;
        gap: 16px;
        flex-wrap: wrap;
    }
    .page-title {
        font-size: 24px;
        font-weight: 700;
        color: #203B2E;
        margin: 0;
        letter-spacing: -0.02em;
    }
    .pill-status-header {
        display: inline-flex;
        align-items: center;
        padding: 5px 14px;
        background-color: #FEF3C7;
        color: #B45309;
        font-size: 11px;
        font-weight: 600;
        border-radius: 12px;
    }

    /* Info Card (4 Columns) */
    .info-card-4col {
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 10px;
        padding: 18px 24px;
        margin-bottom: 20px;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    @media (max-width: 900px) {
        .info-card-4col {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 500px) {
        .info-card-4col {
            grid-template-columns: 1fr;
        }
    }
    .info-col {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .info-label {
        font-size: 11px;
        color: #6A7C70;
    }
    .info-val {
        font-size: 14px;
        font-weight: 700;
        color: #203B2E;
    }

    /* Main Table Comparison Card */
    .card-comparison {
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 10px;
        padding: 22px 24px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    .comparison-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .comparison-title {
        font-size: 15px;
        font-weight: 700;
        color: #203B2E;
        margin: 0;
    }
    .comparison-sub {
        font-size: 11px;
        color: #6A7C70;
        margin-top: 3px;
    }
    .pill-match-tag {
        display: inline-block;
        padding: 4px 12px;
        background: #FEF3C7;
        color: #B45309;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
    }

    /* Table Perbandingan */
    .table-perbandingan {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }
    .table-perbandingan th {
        background-color: #FAFCFA;
        color: #6A7C70;
        font-weight: 600;
        padding: 10px 14px;
        text-align: left;
        border-bottom: 1px solid #EAEFEA;
        font-size: 11px;
    }
    .table-perbandingan td {
        padding: 14px;
        border-bottom: 1px solid #EAEFEA;
        vertical-align: top;
        color: #203B2E;
        font-size: 12px;
    }

    /* Status Badges in Table */
    .badge-status-green {
        display: inline-block;
        padding: 3px 10px;
        background-color: #ECFDF5;
        color: #047857;
        border: 1px solid #D1FAE5;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
    }
    .badge-status-peach {
        display: inline-block;
        padding: 3px 10px;
        background-color: #FEF2F2;
        color: #DC2626;
        border: 1px solid #FCA5A5;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
    }

    /* 2-Column Bottom Layout */
    .bottom-grid-ulang {
        display: grid;
        grid-template-columns: 1.35fr 1fr;
        gap: 20px;
        align-items: start;
        margin-bottom: 24px;
    }
    @media (max-width: 900px) {
        .bottom-grid-ulang {
            grid-template-columns: 1fr;
        }
    }

    /* Section Cards */
    .form-panel-card {
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 10px;
        padding: 22px 24px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    .form-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }
    .form-panel-title {
        font-size: 15px;
        font-weight: 700;
        color: #203B2E;
        margin: 0;
    }
    .form-panel-date {
        font-size: 11px;
        color: #6A7C70;
    }

    /* Form Controls */
    .textarea-custom {
        width: 100%;
        box-sizing: border-box;
        padding: 12px 14px;
        border: 1px solid #E3EAE5;
        border-radius: 8px;
        font-family: inherit;
        font-size: 12px;
        color: #203B2E;
        background: #FFFFFF;
        outline: none;
        resize: vertical;
        line-height: 1.5;
        transition: border-color 0.15s ease;
    }
    .textarea-custom:focus {
        border-color: #103F35;
    }

    /* Radio Group for Hasil Pemeriksaan */
    .hasil-radio-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 16px;
    }
    .hasil-radio-option {
        border: 1px solid #E3EAE5;
        border-radius: 8px;
        padding: 12px 14px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 600;
        color: #203B2E;
        background: #FFFFFF;
        transition: all 0.15s ease;
    }
    .hasil-radio-option.selected {
        border-color: #103F35;
        background-color: #EDF5EE;
    }

    /* Dynamic Notice Boxes */
    .notice-box-green {
        background-color: #EDF5EE;
        border: 1px solid #D6E7DC;
        border-radius: 8px;
        padding: 14px 18px;
        margin-top: 14px;
    }
    .notice-box-peach {
        background-color: #FEF9EE;
        border: 1px solid #FDE68A;
        border-radius: 8px;
        padding: 14px 18px;
        margin-top: 14px;
    }
    .notice-box-title {
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 4px;
    }
    .notice-box-desc {
        font-size: 11px;
        line-height: 1.5;
    }

    /* Bottom Action Bar */
    .bottom-action-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 20px;
        flex-wrap: wrap;
        gap: 14px;
    }
    .action-note-text {
        font-size: 12px;
        color: #6A7C70;
    }
    .action-buttons-group {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .btn-action-kembali {
        background: #FFFFFF;
        color: #203B2E;
        border: 1px solid #D0DDD5;
        border-radius: 6px;
        padding: 9px 20px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 0.15s;
    }
    .btn-action-kembali:hover {
        background: #F4F7F5;
    }
    .btn-action-draf {
        background: #FFFFFF;
        color: #103F35;
        border: 1px solid #103F35;
        border-radius: 6px;
        padding: 9px 18px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.15s;
    }
    .btn-action-draf:hover {
        background: #EDF5EE;
    }
    .btn-action-submit-final {
        background-color: #103F35;
        color: #FFFFFF;
        border: none;
        border-radius: 6px;
        padding: 9px 22px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.15s;
    }
    .btn-action-submit-final:hover {
        background-color: #0c3028;
    }

    /* Modal Backdrop & Dialog */
    .modal-overlay-custom {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(16, 63, 53, 0.5);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .modal-overlay-custom.active {
        display: flex;
    }
    .modal-dialog-white {
        background: #FFFFFF;
        border-radius: 12px;
        max-width: 480px;
        width: 100%;
        padding: 28px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
        box-sizing: border-box;
    }
</style>
@endsection

@section('content')

    {{-- 1. Breadcrumbs --}}
    <div class="breadcrumb-row">
        <a href="{{ route('auditor.penugasan') }}">Penugasan Saya</a>
        <span class="breadcrumb-separator">/</span>
        <a href="{{ route('auditor.penugasan.show', $penugasan->id_penugasan) }}">Detail Pengajuan</a>
        <span class="breadcrumb-separator">/</span>
        <span style="color: #203B2E; font-weight: 600;">Pemeriksaan Ulang</span>
    </div>

    {{-- 2. Page Header --}}
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Pemeriksaan Ulang</h1>
        </div>
        <div>
            <span class="pill-status-header">
                {{ session('catatan_saved') ? 'Perlu Perbaikan' : 'Sedang Diperiksa' }}
            </span>
        </div>
    </div>

    {{-- Banner Notifikasi --}}
    @if(session('db_error') || session('save_failed'))
        <div style="background-color: #FEF2F2; border: 1px solid #FCA5A5; border-radius: 8px; padding: 12px 18px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
            <div style="color: #DC2626; font-size: 13px; font-weight: 500;">
                {{ session('db_error') ?? 'Hasil pemeriksaan ulang gagal disimpan' }}
            </div>
            <button type="button" class="btn-action-submit-final" onclick="document.getElementById('formPemeriksaanUlang').submit()">
                Coba Simpan Lagi
            </button>
        </div>
    @endif

    @if(session('success'))
        <div style="background-color: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; border-radius: 8px; padding: 12px 18px; margin-bottom: 20px; font-size: 13px; font-weight: 500;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('catatan_tambahan_error'))
        <div style="background-color: #FEF9EE; border: 1px solid #FDE68A; color: #92400E; border-radius: 8px; padding: 12px 18px; margin-bottom: 20px; font-size: 13px; font-weight: 500;">
            {{ session('catatan_tambahan_error') }}
        </div>
    @endif

    @if(session('warning_notif'))
        <div style="background-color: #FFFBEB; border: 1px solid #FDE68A; color: #92400E; border-radius: 8px; padding: 12px 18px; margin-bottom: 20px; font-size: 13px; font-weight: 500;">
            {{ session('warning_notif') }}
        </div>
    @endif

    {{-- 3. Identitas Pengajuan Card (4 Kolom - Frame 19) --}}
    <div class="info-card-4col">
        <div class="info-col">
            <span class="info-label">Nomor pengajuan</span>
            <span class="info-val">{{ $penugasan->nomor_pengajuan }}</span>
        </div>
        <div class="info-col">
            <span class="info-label">Pelaku usaha</span>
            <span class="info-val">{{ $penugasan->nama_usaha }}</span>
        </div>
        <div class="info-col">
            <span class="info-label">Produk</span>
            <span class="info-val">{{ $firstProduk->nama_produk ?? 'Keripik pisang original' }}</span>
        </div>
        <div class="info-col">
            <span class="info-label">Auditor pencatat</span>
            <span class="info-val">{{ $penugasan->nama_auditor ?? $user->nama }}</span>
        </div>
    </div>

    {{-- 4. Card Perbandingan Temuan dan Dokumen Revisi (Frame 19) --}}
    <div class="card-comparison">
        <div class="comparison-header">
            <div>
                <h3 class="comparison-title">Perbandingan Temuan dan Dokumen Revisi</h3>
                <div class="comparison-sub">
                    Pemeriksaan awal: {{ \App\Http\Controllers\AuditorPemeriksaanUlangController::formatTanggalIndonesia($pemeriksaanAwal->tanggal_pemeriksaan ?? $penugasan->tanggal_penugasan) }} • Revisi diterima: {{ \App\Http\Controllers\AuditorPemeriksaanUlangController::formatTanggalIndonesia($tanggalRevisiDiterima) }}
                </div>
            </div>
            <div>
                <span class="pill-match-tag">
                    {{ $dokumenSesuaiCount }} dari {{ max(1, $totalDokumenDiterima) }} dokumen sesuai
                </span>
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table class="table-perbandingan">
                <thead>
                    <tr>
                        <th style="width: 28%;">Temuan Sebelumnya</th>
                        <th style="width: 28%;">Catatan Perbaikan</th>
                        <th style="width: 26%;">Dokumen Revisi</th>
                        <th style="width: 18%;">Hasil Perbandingan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($catatanSebelumnya as $idx => $cat)
                        @php
                            $isDocMatching = ($cat->status_tindak_lanjut === 'Revisi Diterima' || $cat->status_tindak_lanjut === 'Sudah Sesuai');
                        @endphp
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: #203B2E; margin-bottom: 2px;">
                                    {{ sprintf('%02d', $idx + 1) }} {{ $cat->kategori_temuan }}
                                </div>
                                <div style="font-size: 11px; color: #475569; line-height: 1.4;">
                                    {{ $cat->detail_ketidaksesuaian }}
                                </div>
                            </td>
                            <td>
                                <div style="font-size: 12px; color: #475569; line-height: 1.4;">
                                    {{ $cat->instruksi_perbaikan }}
                                </div>
                            </td>
                            <td>
                                @if(isset($cat->dokumen) && $cat->dokumen->isNotEmpty())
                                    @foreach($cat->dokumen as $d)
                                        <div style="font-weight: 600; color: #203B2E; margin-bottom: 2px;">
                                            {{ $d->nama_dokumen }} • Revisi {{ sprintf('%02d', $d->revisi_ke) }}
                                        </div>
                                    @endforeach
                                    <div style="font-size: 11px; color: #6A7C70; margin-top: 4px;">
                                        {{ \App\Http\Controllers\AuditorPemeriksaanUlangController::formatTanggalSingkat($cat->dokumen->first()->tanggal_unggah) }} •
                                        <a href="{{ route('auditor.revisi.show', $penugasan->id_penugasan) }}" style="color: #103F35; text-decoration: underline;">
                                            Lihat dokumen
                                        </a>
                                    </div>
                                    @if(!$isDocMatching)
                                        <div style="font-size: 11px; color: #B45309; margin-top: 2px;">
                                            Bukti sanitasi belum lengkap
                                        </div>
                                    @endif
                                @else
                                    <div style="font-weight: 600; color: #203B2E;">
                                        Daftar bahan • Revisi 01
                                    </div>
                                    <div style="font-size: 11px; color: #6A7C70; margin-top: 2px;">
                                        {{ \App\Http\Controllers\AuditorPemeriksaanUlangController::formatTanggalSingkat(now()) }} •
                                        <a href="{{ route('auditor.revisi.show', $penugasan->id_penugasan) }}" style="color: #103F35; text-decoration: underline;">
                                            Lihat dokumen
                                        </a>
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if($isDocMatching)
                                    <span class="badge-status-green">Sesuai</span>
                                    <div style="font-size: 11px; color: #6A7C70; margin-top: 4px;">
                                        Merek dan sertifikat cocok.
                                    </div>
                                @else
                                    <span class="badge-status-peach">Belum Sesuai</span>
                                    <div style="font-size: 11px; color: #6A7C70; margin-top: 4px;">
                                        Paraf petugas belum tersedia.
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        {{-- Data contoh bawaan frame 19 --}}
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: #203B2E; margin-bottom: 2px;">
                                    01 Bahan dan komposisi
                                </div>
                                <div style="font-size: 11px; color: #475569; line-height: 1.4;">
                                    Merek perisa berbeda dari daftar bahan.
                                </div>
                            </td>
                            <td>
                                <div style="font-size: 12px; color: #475569; line-height: 1.4;">
                                    Perbarui daftar bahan dan lampirkan sertifikat halal perisa.
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #203B2E; margin-bottom: 2px;">
                                    Daftar bahan • Revisi 01
                                </div>
                                <div style="font-weight: 600; color: #203B2E; margin-bottom: 2px;">
                                    Sertifikat halal perisa • Revisi 01
                                </div>
                                <div style="font-size: 11px; color: #6A7C70;">
                                    23 Nov 2026 • <a href="{{ route('auditor.revisi.show', $penugasan->id_penugasan) }}" style="color: #103F35; text-decoration: underline;">Lihat dokumen</a>
                                </div>
                            </td>
                            <td>
                                <span class="badge-status-green">Sesuai</span>
                                <div style="font-size: 11px; color: #6A7C70; margin-top: 4px;">
                                    Merek dan sertifikat cocok.
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: #203B2E; margin-bottom: 2px;">
                                    02 Proses produksi
                                </div>
                                <div style="font-size: 11px; color: #475569; line-height: 1.4;">
                                    Catatan pembersihan alat belum tersedia.
                                </div>
                            </td>
                            <td>
                                <div style="font-size: 12px; color: #475569; line-height: 1.4;">
                                    Lengkapi catatan dan bukti penerapan sanitasi alat.
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #203B2E; margin-bottom: 2px;">
                                    Catatan sanitasi • Revisi 01
                                </div>
                                <div style="font-size: 11px; color: #6A7C70;">
                                    24 Nov 2026 • <a href="{{ route('auditor.revisi.show', $penugasan->id_penugasan) }}" style="color: #103F35; text-decoration: underline;">Lihat dokumen</a>
                                </div>
                                <div style="font-size: 11px; color: #92400E; margin-top: 2px;">
                                    Bukti sanitasi belum lengkap
                                </div>
                            </td>
                            <td>
                                <span class="badge-status-peach">Belum Sesuai</span>
                                <div style="font-size: 11px; color: #6A7C70; margin-top: 4px;">
                                    Paraf petugas belum tersedia.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 5. Formulir Pemeriksaan Ulang (Frame 19 & 19.4) --}}
    <form id="formPemeriksaanUlang" method="POST" action="{{ route('auditor.ulang.selesai', $penugasan->id_penugasan) }}">
        @csrf

        <div class="bottom-grid-ulang">
            {{-- Kolom Kiri: Catatan Hasil & Catatan Tambahan --}}
            <div class="form-panel-card">
                <div class="form-panel-header">
                    <h3 class="form-panel-title">Catatan Hasil Pemeriksaan Ulang</h3>
                    <span class="form-panel-date">
                        {{ \App\Http\Controllers\AuditorPemeriksaanUlangController::formatTanggalIndonesia(now()) }}
                    </span>
                </div>

                <div style="margin-bottom: 18px;">
                    <textarea name="catatan_pemeriksaan"
                              id="catatanPemeriksaanInput"
                              class="textarea-custom"
                              rows="3"
                              placeholder="Daftar bahan dan sertifikat halal perisa sudah sesuai. Catatan sanitasi belum dapat diterima karena belum mencantumkan paraf petugas.">{{ old('catatan_pemeriksaan', $pemeriksaanUlang->catatan_pemeriksaan ?? 'Daftar bahan dan sertifikat halal perisa sudah sesuai. Catatan sanitasi belum dapat diterima karena belum mencantumkan paraf petugas.') }}</textarea>
                </div>

                {{-- Bagian Dinamis jika Belum Sesuai (Frame 19, 19.4) --}}
                <div id="sectionCatatanTambahan" style="display: {{ old('hasil_pemeriksaan', $pemeriksaanUlang->hasil_pemeriksaan) === 'Sesuai' ? 'none' : 'block' }};">
                    <label style="font-size: 12px; font-weight: 700; color: #203B2E; display: block; margin-bottom: 6px;">
                        Catatan Perbaikan Tambahan *
                    </label>
                    <textarea name="catatan_perbaikan_tambahan"
                              id="catatanPerbaikanTambahanInput"
                              class="textarea-custom"
                              rows="3"
                              placeholder="Lengkapi paraf petugas pada catatan sanitasi tanggal 22–24 November 2026, lalu unggah kembali dokumen beserta bukti pembersihan alat.">{{ old('catatan_perbaikan_tambahan', 'Lengkapi paraf petugas pada catatan sanitasi tanggal 22–24 November 2026, lalu unggah kembali dokumen beserta bukti pembersihan alat.') }}</textarea>
                </div>

                {{-- Bagian Dinamis jika Sesuai (Frame 19.1, 19.2) --}}
                <div id="sectionRingkasanSesuai" style="display: {{ old('hasil_pemeriksaan', $pemeriksaanUlang->hasil_pemeriksaan) === 'Sesuai' ? 'block' : 'none' }};">
                    <label style="font-size: 12px; font-weight: 700; color: #203B2E; display: block; margin-bottom: 6px;">
                        Ringkasan Tindak Lanjut
                    </label>
                    <div style="background: #FAFCFA; border: 1px solid #E3EAE5; border-radius: 8px; padding: 14px 16px; font-size: 12px; color: #475569; line-height: 1.5;">
                        Tidak ada catatan perbaikan tambahan. Pengajuan dapat dilanjutkan ke tahap penyusunan laporan pemeriksaan.
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Pilihan Hasil Pemeriksaan --}}
            <div class="form-panel-card">
                <div class="form-panel-header">
                    <h3 class="form-panel-title">Hasil Pemeriksaan</h3>
                </div>

                {{-- Radio Button Options --}}
                @php
                    $currentHasil = old('hasil_pemeriksaan', $pemeriksaanUlang->hasil_pemeriksaan ?? 'Tidak Sesuai');
                @endphp
                <div class="hasil-radio-group">
                    <label class="hasil-radio-option {{ $currentHasil === 'Sesuai' ? 'selected' : '' }}" id="radioOptionSesuai">
                        <input type="radio"
                               name="hasil_pemeriksaan"
                               value="Sesuai"
                               {{ $currentHasil === 'Sesuai' ? 'checked' : '' }}
                               onchange="handleHasilChange('Sesuai')"
                               style="accent-color: #103F35;">
                        Sesuai
                    </label>

                    <label class="hasil-radio-option {{ $currentHasil === 'Tidak Sesuai' ? 'selected' : '' }}" id="radioOptionBelumSesuai">
                        <input type="radio"
                               name="hasil_pemeriksaan"
                               value="Tidak Sesuai"
                               {{ $currentHasil === 'Tidak Sesuai' ? 'checked' : '' }}
                               onchange="handleHasilChange('Tidak Sesuai')"
                               style="accent-color: #103F35;">
                        Belum Sesuai
                    </label>
                </div>

                {{-- Kondisi Berhasil Disimpan (Frame 19.4) --}}
                @if(session('catatan_saved'))
                    <div style="background-color: #EDF5EE; border: 1px solid #D6E7DC; border-radius: 8px; padding: 14px 18px; margin-top: 14px;">
                        <div style="font-size: 12px; font-weight: 700; color: #166534; margin-bottom: 4px;">
                            Catatan berhasil disimpan
                        </div>
                        <div style="font-size: 11px; color: #203B2E; line-height: 1.5;">
                            Catatan tersimpan ke riwayat. Status tetap Perlu Perbaikan.
                        </div>
                    </div>
                @else
                    {{-- Kotak Keterangan Dinamis jika Belum Sesuai (Frame 19) --}}
                    <div class="notice-box-peach" id="noticeBoxBelumSesuai" style="display: {{ $currentHasil === 'Sesuai' ? 'none' : 'block' }};">
                        <div class="notice-box-title" style="color: #B45309;">Kembali ke proses perbaikan</div>
                        <div class="notice-box-desc" style="color: #92400E;">
                            Catatan tambahan wajib diisi. Setelah disimpan, pengajuan dikembalikan kepada pelaku usaha untuk melengkapi perbaikan.
                        </div>
                    </div>

                    {{-- Kotak Keterangan Dinamis jika Sesuai (Frame 19.1, 19.2) --}}
                    <div class="notice-box-green" id="noticeBoxSesuai" style="display: {{ $currentHasil === 'Sesuai' ? 'block' : 'none' }};">
                        <div class="notice-box-title" style="color: #166534;">Lanjut ke laporan pemeriksaan</div>
                        <div class="notice-box-desc" style="color: #203B2E;">
                            Seluruh dokumen telah sesuai. Setelah hasil disimpan, pengajuan dapat dilanjutkan ke tahap penyusunan laporan pemeriksaan.
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- 6. Baris Tombol Aksi di Bawah (Frame 19 & 19.4) --}}
        <div class="bottom-action-bar">
            <div class="action-note-text">
                @if(session('catatan_saved'))
                    Hasil: Belum Sesuai • Catatan tambahan tersimpan di riwayat.
                @else
                    Pastikan hasil dan catatan sudah sesuai sebelum disimpan.
                @endif
            </div>

            <div class="action-buttons-group">
                <a href="{{ route('auditor.revisi.show', $penugasan->id_penugasan) }}" class="btn-action-kembali">
                    Kembali
                </a>

                <button type="submit"
                        formaction="{{ route('auditor.ulang.simpan', $penugasan->id_penugasan) }}"
                        class="btn-action-draf">
                    Simpan Draf
                </button>

                <button type="button"
                        class="btn-action-submit-final"
                        onclick="openModalKonfirmasi()">
                    Simpan Hasil Pemeriksaan Ulang
                </button>
            </div>
        </div>
    </form>

    {{-- ========================================================================= --}}
    {{-- MODAL KONFIRMASI SIMPAN HASIL (Frame 19.3) --}}
    {{-- ========================================================================= --}}
    <div id="modalKonfirmasi" class="modal-overlay-custom">
        <div class="modal-dialog-white">
            <div style="font-size: 10px; font-weight: 700; letter-spacing: 0.6px; color: #B45309; text-transform: uppercase; margin-bottom: 6px;">
                KONFIRMASI PENYIMPANAN
            </div>
            <h2 style="font-size: 20px; font-weight: 700; color: #203B2E; margin: 0 0 6px 0;">
                Simpan Hasil Pemeriksaan Ulang?
            </h2>
            <p style="font-size: 12px; color: #6A7C70; margin: 0 0 16px 0; line-height: 1.5;">
                Pastikan hasil pemeriksaan dan catatan sudah benar. Hasil ini menjadi dasar tindak lanjut pengajuan.
            </p>

            {{-- Kartu Info Pengajuan --}}
            <div style="background: #FAFCFA; border: 1px solid #E3EAE5; border-radius: 8px; padding: 14px 16px; margin-bottom: 14px;">
                <div style="font-size: 13px; font-weight: 700; color: #203B2E; margin-bottom: 2px;">
                    {{ $penugasan->nomor_pengajuan }} • {{ $penugasan->nama_usaha }}
                </div>
                <div style="font-size: 12px; color: #6A7C70; margin-bottom: 10px;">
                    {{ $firstProduk->nama_produk ?? 'Keripik pisang original' }}
                </div>
                <div>
                    <span id="modalPillHasil" class="badge-status-peach">
                        Belum Sesuai
                    </span>
                </div>
            </div>

            <div id="modalHasilNote" style="font-size: 12px; color: #6A7C70; line-height: 1.5; margin-bottom: 22px;">
                Pengajuan kembali ke proses perbaikan. Catatan tambahan akan disampaikan kepada pelaku usaha untuk dilengkapi.
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="btn-action-kembali" onclick="closeModalKonfirmasi()">
                    Batal
                </button>
                <button type="button" class="btn-action-submit-final" onclick="submitFinalForm()">
                    Ya, Simpan Hasil
                </button>
            </div>
        </div>
    </div>

@endsection

@section('extra-js')
<script>
    function handleHasilChange(val) {
        var optSesuai = document.getElementById('radioOptionSesuai');
        var optBelumSesuai = document.getElementById('radioOptionBelumSesuai');
        var secTambahan = document.getElementById('sectionCatatanTambahan');
        var secSesuai = document.getElementById('sectionRingkasanSesuai');
        var noticeBelumSesuai = document.getElementById('noticeBoxBelumSesuai');
        var noticeSesuai = document.getElementById('noticeBoxSesuai');
        var catatanTambahanInput = document.getElementById('catatanPerbaikanTambahanInput');

        if (val === 'Sesuai') {
            optSesuai.classList.add('selected');
            optBelumSesuai.classList.remove('selected');
            secTambahan.style.display = 'none';
            secSesuai.style.display = 'block';
            if (noticeBelumSesuai) noticeBelumSesuai.style.display = 'none';
            if (noticeSesuai) noticeSesuai.style.display = 'block';
            if (catatanTambahanInput) catatanTambahanInput.required = false;
        } else {
            optBelumSesuai.classList.add('selected');
            optSesuai.classList.remove('selected');
            secTambahan.style.display = 'block';
            secSesuai.style.display = 'none';
            if (noticeBelumSesuai) noticeBelumSesuai.style.display = 'block';
            if (noticeSesuai) noticeSesuai.style.display = 'none';
            if (catatanTambahanInput) catatanTambahanInput.required = true;
        }
    }

    function openModalKonfirmasi() {
        var selectedHasil = document.querySelector('input[name="hasil_pemeriksaan"]:checked');
        var hasilVal = selectedHasil ? selectedHasil.value : 'Tidak Sesuai';
        var modalPill = document.getElementById('modalPillHasil');
        var modalNote = document.getElementById('modalHasilNote');
        var catatanTambahan = document.getElementById('catatanPerbaikanTambahanInput');

        if (hasilVal === 'Tidak Sesuai' && catatanTambahan && !catatanTambahan.value.trim()) {
            alert('Catatan perbaikan tambahan wajib diisi jika hasil belum sesuai.');
            catatanTambahan.focus();
            return;
        }

        if (hasilVal === 'Sesuai') {
            modalPill.className = 'badge-status-green';
            modalPill.textContent = 'Sesuai';
            modalNote.textContent = 'Pengajuan dapat dilanjutkan ke penyusunan laporan pemeriksaan.';
        } else {
            modalPill.className = 'badge-status-peach';
            modalPill.textContent = 'Belum Sesuai';
            modalNote.textContent = 'Pengajuan kembali ke proses perbaikan. Catatan tambahan akan disampaikan kepada pelaku usaha untuk dilengkapi.';
        }

        document.getElementById('modalKonfirmasi').classList.add('active');
    }

    function closeModalKonfirmasi() {
        document.getElementById('modalKonfirmasi').classList.remove('active');
    }

    function submitFinalForm() {
        document.getElementById('formPemeriksaanUlang').submit();
    }

    // Tutup modal jika klik di luar area dialog
    window.addEventListener('click', function(e) {
        var modal = document.getElementById('modalKonfirmasi');
        if (e.target === modal) {
            closeModalKonfirmasi();
        }
    });
</script>
@endsection
