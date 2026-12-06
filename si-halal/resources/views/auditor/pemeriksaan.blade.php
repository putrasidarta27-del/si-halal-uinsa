@extends('layouts.dashboard')

@section('title', 'Pemeriksaan Audit • SI-HALAL')

@section('extra-css')
<style>
    /* Global Page Styling */
    .page-header-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        gap: 16px;
        flex-wrap: wrap;
    }
    .page-title-group {
        display: flex;
        align-items: center;
        gap: 12px;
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
        padding: 5px 12px;
        background-color: #FEF3C7;
        color: #B45309;
        font-size: 11px;
        font-weight: 600;
        border-radius: 12px;
    }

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

    /* Banners */
    .alert-banner {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 18px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 13px;
        line-height: 1.4;
    }
    .alert-banner.green {
        background-color: #F4F8F5;
        border: 1px solid #D6E7DC;
        color: #203B2E;
    }
    .alert-banner.red {
        background-color: #FEF2F2;
        border: 1px solid #FCA5A5;
        color: #DC2626;
        font-weight: 600;
    }

    /* Ringkasan Pengajuan Card (4 Columns) */
    .summary-card-4col {
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 10px;
        padding: 18px 24px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        display: grid;
        grid-template-columns: 1.2fr 1.3fr 1.5fr 1.2fr;
        gap: 20px;
        align-items: center;
    }
    @media (max-width: 992px) {
        .summary-card-4col {
            grid-template-columns: 1fr 1fr;
        }
    }
    @media (max-width: 576px) {
        .summary-card-4col {
            grid-template-columns: 1fr;
        }
    }
    .summary-col {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .summary-label {
        font-size: 11px;
        color: #7C8B80;
        font-weight: 500;
    }
    .summary-val-reg {
        font-size: 18px;
        font-weight: 700;
        color: #203B2E;
    }
    .summary-val-main {
        font-size: 13px;
        font-weight: 700;
        color: #203B2E;
    }
    .summary-val-sub {
        font-size: 11px;
        color: #6A7C70;
    }

    /* Grid 2 Columns for Checklists & Details */
    .grid-2col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media (max-width: 860px) {
        .grid-2col {
            grid-template-columns: 1fr;
        }
    }

    /* Card Box */
    .content-box {
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 10px;
        padding: 20px 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .box-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 6px;
    }
    .box-title {
        font-size: 14px;
        font-weight: 700;
        color: #203B2E;
        margin: 0;
    }
    .pill-counter {
        display: inline-block;
        padding: 2px 8px;
        background: #F3F6F4;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        color: #41805A;
    }
    .pill-counter.warning {
        background: #FEF3C7;
        color: #B45309;
    }
    .box-desc {
        font-size: 12px;
        color: #7C8B80;
        margin: 0 0 16px 0;
    }

    /* Checklist Items */
    .checklist-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .checklist-item {
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        user-select: none;
    }
    .checklist-checkbox-custom {
        width: 18px;
        height: 18px;
        border-radius: 4px;
        background: #103F35;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #FFFFFF;
        flex-shrink: 0;
        transition: all 0.15s;
    }
    .checklist-checkbox-custom.unchecked {
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        color: transparent;
    }
    .checklist-checkbox-custom.warning-uncheck {
        background: #FEF3C7;
        border: 1px solid #F59E0B;
        color: #B45309;
    }
    .checklist-text {
        font-size: 12px;
        font-weight: 500;
        color: #203B2E;
    }
    .checklist-text.warning-text {
        color: #475569;
    }

    /* Catatan Textarea */
    .catatan-textarea {
        width: 100%;
        min-height: 100px;
        border: 1px solid #E3EAE5;
        border-radius: 8px;
        padding: 12px 14px;
        font-family: inherit;
        font-size: 12px;
        color: #203B2E;
        background: #FFFFFF;
        outline: none;
        resize: vertical;
        line-height: 1.5;
        transition: border-color 0.15s;
    }
    .catatan-textarea:focus {
        border-color: #103F35;
    }
    .catatan-sub {
        font-size: 11px;
        color: #7C8B80;
        margin-top: 8px;
    }
    .catatan-error-msg {
        font-size: 11px;
        color: #DC2626;
        margin-top: 8px;
        font-weight: 500;
    }

    /* Hasil Radio Group */
    .radio-card-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 14px;
    }
    .radio-card {
        border: 1px solid #E3EAE5;
        border-radius: 8px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        background: #FFFFFF;
        transition: all 0.15s;
    }
    .radio-card.active-sesuai {
        border-color: #A7F3D0;
        background-color: #F0FDF4;
    }
    .radio-card.active-tidak {
        border-color: #FED7AA;
        background-color: #FFF7ED;
    }
    .radio-circle {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 1.5px solid #CBD5E1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #FFFFFF;
    }
    .radio-circle-inner {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: none;
    }
    .radio-card.active-sesuai .radio-circle {
        border-color: #103F35;
    }
    .radio-card.active-sesuai .radio-circle-inner {
        display: block;
        background-color: #103F35;
    }
    .radio-card.active-tidak .radio-circle {
        border-color: #EA580C;
    }
    .radio-card.active-tidak .radio-circle-inner {
        display: block;
        background-color: #EA580C;
    }
    .radio-label {
        font-size: 12px;
        font-weight: 600;
        color: #203B2E;
    }

    /* Radio Info Box */
    .radio-info-box {
        border-radius: 8px;
        padding: 12px 14px;
        font-size: 12px;
        line-height: 1.4;
    }
    .radio-info-box.sesuai {
        background-color: #F7FAF8;
        border: 1px solid #E3EAE5;
        color: #203B2E;
    }
    .radio-info-box.tidak {
        background-color: #FFF7ED;
        border: 1px solid #FED7AA;
        color: #9A3412;
    }
    .radio-info-title {
        font-weight: 700;
        margin-bottom: 2px;
    }
    .radio-info-sub {
        font-size: 11px;
        color: inherit;
        opacity: 0.9;
    }

    /* Bottom Action Bar */
    .action-bar-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 10px;
        flex-wrap: wrap;
        gap: 16px;
    }
    .action-sub-text {
        font-size: 11px;
        color: #7C8B80;
    }
    .btn-group-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .btn-outline-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 18px;
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        color: #203B2E;
        cursor: pointer;
        transition: all 0.15s;
    }
    .btn-outline-action:hover {
        background: #F6F8F6;
        border-color: #CBD9D0;
    }
    .btn-primary-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 20px;
        background-color: #103F35;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        color: #FFFFFF;
        cursor: pointer;
        transition: background-color 0.15s;
    }
    .btn-primary-action:hover {
        background-color: #0B2B24;
    }

    /* Modal Konfirmasi */
    .modal-backdrop-custom {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(16, 63, 53, 0.45);
        z-index: 1050;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .modal-backdrop-custom.active {
        display: flex;
    }
    .modal-box-card {
        background: #FFFFFF;
        border-radius: 12px;
        max-width: 500px;
        width: 100%;
        box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        overflow: hidden;
    }
    .modal-header-section {
        padding: 18px 24px 12px 24px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
    }
    .modal-mini-title {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.05em;
        color: #7C8B80;
        text-transform: uppercase;
        margin-bottom: 6px;
    }
    .modal-main-heading {
        font-size: 18px;
        font-weight: 700;
        color: #203B2E;
        margin: 0 0 6px 0;
    }
    .modal-sub-desc {
        font-size: 12px;
        color: #6A7C70;
        margin: 0;
        line-height: 1.4;
    }
    .modal-close-btn {
        background: none;
        border: none;
        color: #7C8B80;
        cursor: pointer;
        padding: 4px;
    }
    .modal-body-section {
        padding: 0 24px 20px 24px;
    }
    .modal-summary-box {
        background: #F9FAF9;
        border: 1px solid #EDF1EA;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 16px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .modal-summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
    }
    .modal-summary-label {
        color: #7C8B80;
    }
    .modal-summary-val {
        font-weight: 600;
        color: #203B2E;
    }
    .modal-info-panel {
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 12px;
        line-height: 1.4;
    }
    .modal-info-panel.green {
        background: #F4F8F5;
        border: 1px solid #D6E7DC;
        color: #203B2E;
    }
    .modal-info-panel.orange {
        background: #FFF7ED;
        border: 1px solid #FED7AA;
        color: #9A3412;
    }
    .modal-info-title {
        font-weight: 700;
        margin-bottom: 2px;
    }
    .modal-info-desc {
        font-size: 11px;
        color: inherit;
        opacity: 0.95;
    }
    .modal-footer-section {
        padding: 14px 24px;
        background: #F9FAF9;
        border-top: 1px solid #EDF1EA;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }
</style>
@endsection

@section('content')

{{-- Breadcrumbs --}}
<div class="breadcrumb-row">
    <a href="{{ route('auditor.penugasan') }}">Penugasan Saya</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('auditor.penugasan.show', $penugasan->id_penugasan) }}">Detail Pengajuan</a>
    <span class="breadcrumb-separator">/</span>
    <span>Pemeriksaan Audit</span>
</div>

{{-- Page Header --}}
<div class="page-header-row">
    <div class="page-title-group">
        <h1 class="page-title">Pemeriksaan Audit</h1>
    </div>
    <div>
        <span class="pill-status-header">Sedang Diperiksa</span>
    </div>
</div>

{{-- Banner Notifikasi --}}
@if(session('db_error'))
    {{-- Frame 16.6: Gagal Menyimpan --}}
    <div class="alert-banner red">
        <span>Hasil pemeriksaan gagal disimpan</span>
    </div>
@elseif(session('success'))
    <div class="alert-banner green" style="background-color: #EDF5EE; border-color: #C6E2D1; color: #166534;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <path d="m9 12 2 2 4-4"></path>
        </svg>
        <span>{{ session('success') }}</span>
    </div>
@else
    {{-- Frame 16: Banner Default Info Akses --}}
    <div class="alert-banner green">
        <span>Hanya pengajuan yang ditugaskan kepada Anda yang dapat diperiksa. Data pengajuan tidak dapat diedit.</span>
    </div>
@endif

{{-- Ringkasan Pengajuan (4 Kolom) --}}
<div class="summary-card-4col">
    <div class="summary-col">
        <span class="summary-label">Nomor pengajuan</span>
        <span class="summary-val-reg">{{ $penugasan->nomor_pengajuan }}</span>
    </div>
    <div class="summary-col">
        <span class="summary-label">Pelaku usaha</span>
        <span class="summary-val-main">{{ $penugasan->nama_usaha }}</span>
    </div>
    <div class="summary-col">
        <span class="summary-label">Produk</span>
        @forelse($produkList as $produk)
            <span class="summary-val-main">{{ $produk->nama_produk }}</span>
            @if($produk->varian_produk || $produk->merek_dagang)
                <span class="summary-val-sub">
                    {{ $produk->varian_produk }}
                    @if($produk->varian_produk && $produk->merek_dagang) • @endif
                    {{ $produk->merek_dagang }}
                </span>
            @endif
        @empty
            <span class="summary-val-main">-</span>
        @endforelse
    </div>
    <div class="summary-col">
        <span class="summary-label">Auditor yang ditugaskan</span>
        <span class="summary-val-main">{{ $user->nama_lengkap ?? $user->name ?? 'Ahmad Fauzi' }}</span>
        <span class="summary-val-sub">
            {{ \App\Http\Controllers\AuditorPemeriksaanController::formatTanggalPanjang($penugasan->tanggal_penugasan) }}
        </span>
    </div>
</div>

{{-- Formulir Pemeriksaan --}}
<form id="formPemeriksaan" method="POST" action="{{ route('auditor.pemeriksaan.simpan', $penugasan->id_penugasan) }}">
    @csrf

    {{-- Grid 2 Kolom Checklist --}}
    <div class="grid-2col">
        {{-- Kartu Kiri: Pemeriksaan dokumen --}}
        <div class="content-box">
            <div>
                <div class="box-header">
                    <h3 class="box-title">Pemeriksaan dokumen</h3>
                    <span class="pill-counter" id="dokumenCounterBadge">4/4</span>
                </div>
                <p class="box-desc">Pastikan dokumen lengkap dan dapat dibaca.</p>

                <div class="checklist-list">
                    @foreach($checklistDokumen as $docItem)
                        @php
                            $isChecked = old('checklist.' . $docItem->id_checklist, $docItem->hasil ?? 'Sesuai') === 'Sesuai';
                        @endphp
                        <label class="checklist-item" onclick="toggleChecklist(this)">
                            <input type="checkbox" name="checklist[{{ $docItem->id_checklist }}]" value="Sesuai" {{ $isChecked ? 'checked' : '' }} style="display: none;" class="chk-input doc-chk">
                            <span class="checklist-checkbox-custom {{ $isChecked ? '' : 'unchecked' }}">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </span>
                            <span class="checklist-text">{{ $docItem->butir_pemeriksaan }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Kartu Kanan: Kesesuaian produk dan bahan --}}
        <div class="content-box">
            <div>
                <div class="box-header">
                    <h3 class="box-title">Kesesuaian produk dan bahan</h3>
                    <span class="pill-counter" id="produkCounterBadge">4/4</span>
                </div>
                <p class="box-desc">Cocokkan data pengajuan dengan kondisi aktual.</p>

                <div class="checklist-list">
                    @foreach($checklistProduk as $prodItem)
                        @php
                            $isChecked = old('checklist.' . $prodItem->id_checklist, $prodItem->hasil ?? 'Sesuai') === 'Sesuai';
                        @endphp
                        <label class="checklist-item" onclick="toggleChecklist(this)">
                            <input type="checkbox" name="checklist[{{ $prodItem->id_checklist }}]" value="Sesuai" {{ $isChecked ? 'checked' : '' }} style="display: none;" class="chk-input prod-chk">
                            <span class="checklist-checkbox-custom {{ $isChecked ? '' : 'warning-uncheck' }}">
                                @if($isChecked)
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                @else
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                    </svg>
                                @endif
                            </span>
                            <span class="checklist-text {{ $isChecked ? '' : 'warning-text' }}">
                                {{ $prodItem->butir_pemeriksaan }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Grid 2 Kolom Catatan & Hasil Pemeriksaan --}}
    <div class="grid-2col">
        {{-- Kartu Kiri: Catatan Pemeriksaan --}}
        <div class="content-box">
            <div>
                <div class="box-header">
                    <h3 class="box-title">Catatan pemeriksaan</h3>
                    <span style="font-size: 11px; color: #7C8B80;">
                        {{ \App\Http\Controllers\AuditorPemeriksaanController::formatTanggalPanjang($pemeriksaan->tanggal_pemeriksaan ?? now()) }}
                    </span>
                </div>

                <div style="margin-top: 10px;">
                    <textarea name="catatan_pemeriksaan" id="catatanPemeriksaanInput" class="catatan-textarea" rows="4" placeholder="Tulis catatan temuan atau hasil pemeriksaan...">{{ old('catatan_pemeriksaan', $pemeriksaan->catatan_pemeriksaan ?? '') }}</textarea>
                    
                    <div id="catatanDefaultSub" class="catatan-sub">
                        Catat temuan, bukti pendukung, dan kesimpulan pemeriksaan.
                    </div>
                    <div id="catatanRequiredWarning" class="catatan-error-msg" style="display: none;">
                        Catatan wajib diisi untuk hasil Tidak Sesuai.
                    </div>
                    @if(session('catatan_error'))
                        <div class="catatan-error-msg" style="display: block;">
                            {{ session('catatan_error') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kartu Kanan: Hasil Pemeriksaan --}}
        <div class="content-box">
            <div>
                <div class="box-header">
                    <h3 class="box-title">Hasil pemeriksaan</h3>
                </div>

                @php
                    $currentHasil = old('hasil_pemeriksaan', $pemeriksaan->hasil_pemeriksaan ?? 'Sesuai');
                    if (!$currentHasil) $currentHasil = 'Sesuai';
                @endphp

                <input type="hidden" name="hasil_pemeriksaan" id="hasilPemeriksaanVal" value="{{ $currentHasil }}">

                <div class="radio-card-grid" style="margin-top: 10px;">
                    <div class="radio-card {{ $currentHasil === 'Sesuai' ? 'active-sesuai' : '' }}" id="radioCardSesuai" onclick="selectHasil('Sesuai')">
                        <div class="radio-circle">
                            <div class="radio-circle-inner"></div>
                        </div>
                        <span class="radio-label">Sesuai</span>
                    </div>

                    <div class="radio-card {{ $currentHasil === 'Tidak Sesuai' ? 'active-tidak' : '' }}" id="radioCardTidakSesuai" onclick="selectHasil('Tidak Sesuai')">
                        <div class="radio-circle">
                            <div class="radio-circle-inner"></div>
                        </div>
                        <span class="radio-label">Tidak Sesuai</span>
                    </div>
                </div>

                {{-- Box Keterangan Sesuai (Frame 16) --}}
                <div class="radio-info-box sesuai" id="infoBoxSesuai" style="{{ $currentHasil === 'Sesuai' ? '' : 'display: none;' }}">
                    <div class="radio-info-title">Lanjut ke laporan pemeriksaan</div>
                    <div class="radio-info-sub">Setelah diselesaikan, hasil Sesuai dapat dilanjutkan ke penyusunan laporan.</div>
                </div>

                {{-- Box Keterangan Tidak Sesuai (Frame 16.1) --}}
                <div class="radio-info-box tidak" id="infoBoxTidakSesuai" style="{{ $currentHasil === 'Tidak Sesuai' ? '' : 'display: none;' }}">
                    <div class="radio-info-title">Buat catatan perbaikan</div>
                    <div class="radio-info-sub">Hasil Tidak Sesuai diarahkan ke catatan perbaikan, bukan ke laporan pemeriksaan.</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Action Bar --}}
    <div class="action-bar-bottom">
        <div>
            @if(session('db_error'))
                <span class="action-sub-text">Data pemeriksaan tetap tersimpan di formulir. Silakan coba lagi.</span>
            @else
                <span class="action-sub-text">Draf dapat disimpan sebelum pemeriksaan diselesaikan.</span>
            @endif
        </div>
        <div class="btn-group-right">
            <button type="button" class="btn-outline-action" onclick="openModalSimpanDraf()">
                @if(session('db_error'))
                    Coba Simpan Lagi
                @else
                    Simpan Pemeriksaan
                @endif
            </button>
            <button type="button" class="btn-primary-action" onclick="openModalSelesaikan()">
                Selesaikan Pemeriksaan
            </button>
        </div>
    </div>
</form>

{{-- =========================================================
     MODAL 1: KONFIRMASI SIMPAN DRAF (FRAME 16.2 & 16.4)
     ========================================================= --}}
<div class="modal-backdrop-custom" id="modalSimpanDraf">
    <div class="modal-box-card">
        <div class="modal-header-section">
            <div>
                <div class="modal-mini-title">KONFIRMASI PEMERIKSAAN</div>
                <h3 class="modal-main-heading">Simpan hasil pemeriksaan?</h3>
                <p class="modal-sub-desc">Checklist, catatan, dan hasil pemeriksaan akan disimpan sebagai draf. Pemeriksaan belum diselesaikan.</p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeModal('modalSimpanDraf')">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <div class="modal-body-section">
            <div class="modal-summary-box">
                <div class="modal-summary-row">
                    <span class="modal-summary-label">Nomor pengajuan</span>
                    <span class="modal-summary-val">{{ $penugasan->nomor_pengajuan }}</span>
                </div>
                <div class="modal-summary-row">
                    <span class="modal-summary-label">Pelaku usaha</span>
                    <span class="modal-summary-val">{{ $penugasan->nama_usaha }}</span>
                </div>
                <div class="modal-summary-row">
                    <span class="modal-summary-label">Auditor</span>
                    <span class="modal-summary-val">{{ $user->nama_lengkap ?? $user->name ?? 'Ahmad Fauzi' }}</span>
                </div>
                <div class="modal-summary-row">
                    <span class="modal-summary-label">Hasil pemeriksaan</span>
                    <span class="modal-summary-val" id="modalDraftHasilText">Sesuai</span>
                </div>
            </div>

            <div class="modal-info-panel green">
                <div class="modal-info-title">Draf tetap dapat diperbarui</div>
                <div class="modal-info-desc">Anda dapat melanjutkan pemeriksaan dan memilih Selesaikan Pemeriksaan setelah seluruh data dipastikan benar.</div>
            </div>
        </div>

        <div class="modal-footer-section">
            <button type="button" class="btn-outline-action" onclick="closeModal('modalSimpanDraf')">Batal</button>
            <button type="button" class="btn-primary-action" onclick="submitDraftForm()">Ya, Simpan</button>
        </div>
    </div>
</div>

{{-- =========================================================
     MODAL 2: KONFIRMASI SELESAIKAN (FRAME 16.3 & 16.5)
     ========================================================= --}}
<div class="modal-backdrop-custom" id="modalSelesaikan">
    <div class="modal-box-card">
        <div class="modal-header-section">
            <div>
                <div class="modal-mini-title">KONFIRMASI PEMERIKSAAN</div>
                <h3 class="modal-main-heading">Selesaikan pemeriksaan?</h3>
                <p class="modal-sub-desc">Pastikan seluruh checklist dan catatan pemeriksaan sudah benar sebelum melanjutkan.</p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeModal('modalSelesaikan')">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <div class="modal-body-section">
            <div class="modal-summary-box">
                <div class="modal-summary-row">
                    <span class="modal-summary-label">Nomor pengajuan</span>
                    <span class="modal-summary-val">{{ $penugasan->nomor_pengajuan }}</span>
                </div>
                <div class="modal-summary-row">
                    <span class="modal-summary-label">Pelaku usaha</span>
                    <span class="modal-summary-val">{{ $penugasan->nama_usaha }}</span>
                </div>
                <div class="modal-summary-row">
                    <span class="modal-summary-label">Auditor</span>
                    <span class="modal-summary-val">{{ $user->nama_lengkap ?? $user->name ?? 'Ahmad Fauzi' }}</span>
                </div>
                <div class="modal-summary-row">
                    <span class="modal-summary-label">Hasil pemeriksaan</span>
                    <span class="modal-summary-val" id="modalFinalHasilText">Sesuai</span>
                </div>
            </div>

            {{-- Panel Informasi Sesuai (Frame 16.3) --}}
            <div class="modal-info-panel green" id="modalFinalInfoSesuai">
                <div class="modal-info-title">Berikutnya: laporan pemeriksaan</div>
                <div class="modal-info-desc">Hasil Sesuai dapat dilanjutkan ke penyusunan laporan pemeriksaan. Data pengajuan tetap hanya-baca.</div>
            </div>

            {{-- Panel Informasi Tidak Sesuai (Frame 16.5) --}}
            <div class="modal-info-panel orange" id="modalFinalInfoTidakSesuai" style="display: none;">
                <div class="modal-info-title">Berikutnya: catatan perbaikan</div>
                <div class="modal-info-desc">Auditor diarahkan membuat catatan perbaikan berdasarkan temuan. Pengajuan belum dapat dilanjutkan ke laporan.</div>
            </div>
        </div>

        <div class="modal-footer-section">
            <button type="button" class="btn-outline-action" onclick="closeModal('modalSelesaikan')">Batal</button>
            <button type="button" class="btn-primary-action" onclick="submitFinalForm()">Simpan & Selesaikan</button>
        </div>
    </div>
</div>

@endsection

@section('extra-js')
<script>
    function updateCounters() {
        const docCheckboxes = document.querySelectorAll('.doc-chk');
        const checkedDocs = document.querySelectorAll('.doc-chk:checked').length;
        const totalDocs = docCheckboxes.length;
        const docBadge = document.getElementById('dokumenCounterBadge');
        if (docBadge) {
            docBadge.innerText = checkedDocs + '/' + totalDocs;
            if (checkedDocs < totalDocs) {
                docBadge.classList.add('warning');
            } else {
                docBadge.classList.remove('warning');
            }
        }

        const prodCheckboxes = document.querySelectorAll('.prod-chk');
        const checkedProds = document.querySelectorAll('.prod-chk:checked').length;
        const totalProds = prodCheckboxes.length;
        const prodBadge = document.getElementById('produkCounterBadge');
        if (prodBadge) {
            prodBadge.innerText = checkedProds + '/' + totalProds;
            if (checkedProds < totalProds) {
                prodBadge.classList.add('warning');
            } else {
                prodBadge.classList.remove('warning');
            }
        }
    }

    function toggleChecklist(labelEl) {
        const checkbox = labelEl.querySelector('.chk-input');
        checkbox.checked = !checkbox.checked;

        const customBox = labelEl.querySelector('.checklist-checkbox-custom');
        const textSpan = labelEl.querySelector('.checklist-text');

        if (checkbox.checked) {
            customBox.className = 'checklist-checkbox-custom';
            customBox.innerHTML = '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>';
            textSpan.classList.remove('warning-text');
        } else {
            if (checkbox.classList.contains('prod-chk')) {
                customBox.className = 'checklist-checkbox-custom warning-uncheck';
                customBox.innerHTML = '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line></svg>';
                textSpan.classList.add('warning-text');
            } else {
                customBox.className = 'checklist-checkbox-custom unchecked';
                customBox.innerHTML = '';
                textSpan.classList.remove('warning-text');
            }
        }

        updateCounters();
    }

    function selectHasil(hasil) {
        document.getElementById('hasilPemeriksaanVal').value = hasil;
        const cardSesuai = document.getElementById('radioCardSesuai');
        const cardTidak = document.getElementById('radioCardTidakSesuai');
        const infoSesuai = document.getElementById('infoBoxSesuai');
        const infoTidak = document.getElementById('infoBoxTidakSesuai');
        const catatanWarning = document.getElementById('catatanRequiredWarning');
        const catatanSub = document.getElementById('catatanDefaultSub');

        if (hasil === 'Sesuai') {
            cardSesuai.className = 'radio-card active-sesuai';
            cardTidak.className = 'radio-card';
            infoSesuai.style.display = 'block';
            infoTidak.style.display = 'none';
            if (catatanWarning) catatanWarning.style.display = 'none';
            if (catatanSub) catatanSub.style.display = 'block';
        } else {
            cardSesuai.className = 'radio-card';
            cardTidak.className = 'radio-card active-tidak';
            infoSesuai.style.display = 'none';
            infoTidak.style.display = 'block';
            if (catatanWarning) catatanWarning.style.display = 'block';
            if (catatanSub) catatanSub.style.display = 'none';
        }
    }

    function openModalSimpanDraf() {
        const currentHasil = document.getElementById('hasilPemeriksaanVal').value;
        const draftHasilText = document.getElementById('modalDraftHasilText');
        draftHasilText.innerText = currentHasil;
        if (currentHasil === 'Tidak Sesuai') {
            draftHasilText.style.color = '#EA580C';
        } else {
            draftHasilText.style.color = '#203B2E';
        }
        document.getElementById('modalSimpanDraf').classList.add('active');
    }

    function openModalSelesaikan() {
        const currentHasil = document.getElementById('hasilPemeriksaanVal').value;
        const catatanVal = document.getElementById('catatanPemeriksaanInput').value.trim();

        // Validasi cepat jika Tidak Sesuai tapi catatan kosong
        if (currentHasil === 'Tidak Sesuai' && catatanVal === '') {
            selectHasil('Tidak Sesuai');
            document.getElementById('catatanPemeriksaanInput').focus();
            alert('Catatan pemeriksaan wajib diisi untuk hasil Tidak Sesuai.');
            return;
        }

        const finalHasilText = document.getElementById('modalFinalHasilText');
        finalHasilText.innerText = currentHasil;

        const infoSesuai = document.getElementById('modalFinalInfoSesuai');
        const infoTidak = document.getElementById('modalFinalInfoTidakSesuai');

        if (currentHasil === 'Tidak Sesuai') {
            finalHasilText.style.color = '#EA580C';
            infoSesuai.style.display = 'none';
            infoTidak.style.display = 'block';
        } else {
            finalHasilText.style.color = '#203B2E';
            infoSesuai.style.display = 'block';
            infoTidak.style.display = 'none';
        }

        document.getElementById('modalSelesaikan').classList.add('active');
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('active');
    }

    function submitDraftForm() {
        const form = document.getElementById('formPemeriksaan');
        form.action = "{{ route('auditor.pemeriksaan.simpan', $penugasan->id_penugasan) }}";
        form.submit();
    }

    function submitFinalForm() {
        const form = document.getElementById('formPemeriksaan');
        form.action = "{{ route('auditor.pemeriksaan.selesai', $penugasan->id_penugasan) }}";
        form.submit();
    }

    // Escape listener
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal('modalSimpanDraf');
            closeModal('modalSelesaikan');
        }
    });

    // Inisialisasi awal
    document.addEventListener('DOMContentLoaded', function() {
        updateCounters();
        const initialHasil = document.getElementById('hasilPemeriksaanVal').value;
        selectHasil(initialHasil);
    });
</script>
@endsection
