@extends('layouts.dashboard')

@section('title', $viewMode === 'detail' ? 'Detail Pengajuan Auditor • SI-HALAL' : 'Penugasan Saya • SI-HALAL')

@section('extra-css')
<style>
    /* Global Page Styling */
    .page-header-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 20px;
        gap: 16px;
        flex-wrap: wrap;
    }
    .page-title {
        font-size: 24px;
        font-weight: 700;
        color: #203B2E;
        margin: 0 0 6px 0;
        letter-spacing: -0.02em;
    }
    .page-subtitle {
        font-size: 13px;
        color: #6A7C70;
        margin: 0;
    }
    .auditor-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        color: #203B2E;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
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

    /* Alerts */
    .alert-banner {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 18px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 13px;
        line-height: 1.5;
    }
    .alert-banner.green {
        background-color: #F4F8F5;
        border: 1px solid #D6E7DC;
        color: #203B2E;
    }
    .alert-banner.green .alert-icon {
        color: #41805A;
        flex-shrink: 0;
        margin-top: 1px;
    }
    .alert-banner.amber {
        background-color: #FFFBEB;
        border: 1px solid #FDE68A;
        color: #92400E;
    }
    .alert-banner.amber .alert-icon {
        color: #D97706;
        flex-shrink: 0;
        margin-top: 1px;
    }
    .alert-banner-title {
        font-weight: 700;
        margin-bottom: 2px;
    }
    .alert-banner-sub {
        font-size: 12px;
        color: inherit;
        opacity: 0.9;
    }

    /* Badges */
    .badge-readonly {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        background: #F3F4F6;
        border: 1px solid #E5E7EB;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        color: #4B5563;
    }

    /* Filter Card */
    .filter-card {
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 10px;
        padding: 16px 20px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    .filter-form-grid {
        display: grid;
        grid-template-columns: 1fr 220px 200px auto;
        gap: 14px;
        align-items: end;
    }
    @media (max-width: 992px) {
        .filter-form-grid {
            grid-template-columns: 1fr 1fr;
        }
    }
    @media (max-width: 600px) {
        .filter-form-grid {
            grid-template-columns: 1fr;
        }
    }
    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .filter-label {
        font-size: 12px;
        font-weight: 600;
        color: #203B2E;
    }
    .filter-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .filter-input-wrap svg {
        position: absolute;
        left: 12px;
        color: #7C8B80;
        pointer-events: none;
    }
    .filter-input {
        width: 100%;
        height: 40px;
        padding: 0 14px 0 38px;
        border: 1px solid #E3EAE5;
        border-radius: 7px;
        font-size: 12px;
        color: #203B2E;
        background: #FFFFFF;
        outline: none;
        transition: border-color 0.15s;
    }
    .filter-input:focus {
        border-color: #103F35;
    }
    .filter-select {
        height: 40px;
        padding: 0 14px;
        border: 1px solid #E3EAE5;
        border-radius: 7px;
        font-size: 12px;
        color: #203B2E;
        background: #FFFFFF;
        outline: none;
        cursor: pointer;
        transition: border-color 0.15s;
    }
    .filter-select:focus {
        border-color: #103F35;
    }
    .btn-reset-filter {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 40px;
        padding: 0 18px;
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 500;
        color: #203B2E;
        text-decoration: none;
        transition: all 0.15s;
        cursor: pointer;
        white-space: nowrap;
    }
    .btn-reset-filter:hover {
        background: #F6F8F6;
        border-color: #CBD9D0;
    }

    /* Main Table Card */
    .main-card {
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        overflow: hidden;
    }
    .main-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 24px;
        border-bottom: 1px solid #EDF1EA;
        flex-wrap: wrap;
        gap: 12px;
    }
    .main-card-title-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .main-card-title {
        font-size: 16px;
        font-weight: 700;
        color: #203B2E;
        margin: 0;
    }
    .pill-count {
        display: inline-block;
        padding: 2px 9px;
        background: #F2F5F3;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 700;
        color: #41805A;
    }
    .main-card-meta {
        font-size: 12px;
        color: #7C8B80;
    }

    /* Table */
    .table-container {
        width: 100%;
        overflow-x: auto;
    }
    .custom-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        text-align: left;
    }
    .custom-table th {
        padding: 12px 20px;
        background: #F9FAF9;
        color: #6A7C70;
        font-weight: 600;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        border-bottom: 1px solid #EDF1EA;
        white-space: nowrap;
    }
    .custom-table td {
        padding: 14px 20px;
        border-bottom: 1px solid #EDF1EA;
        color: #203B2E;
        vertical-align: middle;
    }
    .custom-table tbody tr:hover {
        background-color: #FBFDFB;
    }
    .custom-table tbody tr:last-child td {
        border-bottom: none;
    }
    .nomor-pengajuan-cell {
        font-weight: 600;
        color: #203B2E;
    }

    /* Status Pills */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }
    .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }
    .pill-ditugaskan {
        background-color: #FEF3C7;
        color: #B45309;
    }
    .pill-ditugaskan .status-dot { background-color: #F59E0B; }

    .pill-sedang-diperiksa {
        background-color: #EFF6FF;
        color: #2563EB;
    }
    .pill-sedang-diperiksa .status-dot { background-color: #3B82F6; }

    .pill-perlu-perbaikan {
        background-color: #FEE2E2;
        color: #DC2626;
    }
    .pill-perlu-perbaikan .status-dot { background-color: #EF4444; }

    .pill-selesai {
        background-color: #EDF5EE;
        color: #41805A;
    }
    .pill-selesai .status-dot { background-color: #41805A; }

    .pill-menunggu-verifikasi {
        background-color: #F3F4F6;
        color: #4B5563;
    }
    .pill-menunggu-verifikasi .status-dot { background-color: #9CA3AF; }

    /* Action button */
    .btn-table-action {
        display: inline-flex;
        align-items: center;
        padding: 6px 14px;
        background-color: #FFFFFF;
        color: #203B2E;
        border: 1px solid #E3EAE5;
        font-size: 11px;
        font-weight: 600;
        border-radius: 6px;
        text-decoration: none;
        transition: all 0.15s;
        cursor: pointer;
        white-space: nowrap;
    }
    .btn-table-action:hover {
        background-color: #F6F8F6;
        border-color: #CBD9D0;
    }

    /* Empty states */
    .empty-state-container {
        padding: 56px 24px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .empty-state-icon-circle {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #F3F6F4;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6A7C70;
        margin-bottom: 16px;
    }
    .empty-state-title {
        font-size: 15px;
        font-weight: 700;
        color: #203B2E;
        margin: 0 0 6px 0;
    }
    .empty-state-desc {
        font-size: 12px;
        color: #6A7C70;
        max-width: 440px;
        margin: 0 auto 20px auto;
        line-height: 1.5;
    }
    .btn-action-primary {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 20px;
        background-color: #103F35;
        color: #FFFFFF;
        font-size: 12px;
        font-weight: 600;
        border-radius: 6px;
        text-decoration: none;
        transition: background-color 0.15s;
        border: none;
        cursor: pointer;
    }
    .btn-action-primary:hover {
        background-color: #0B2B24;
    }

    /* Pagination */
    .pagination-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 24px;
        border-top: 1px solid #EDF1EA;
        font-size: 11px;
        color: #6A7C70;
        flex-wrap: wrap;
        gap: 12px;
    }
    .pagination-links {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .page-link-custom {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 30px;
        padding: 0 8px;
        font-size: 11px;
        font-weight: 500;
        color: #6A7C70;
        background: #FFFFFF;
        border-radius: 5px;
        text-decoration: none;
        transition: all 0.15s;
        border: 1px solid transparent;
    }
    .page-link-custom:hover:not(.disabled) {
        background: #F0F4F1;
        color: #103F35;
    }
    .page-link-custom.active {
        background: #103F35;
        color: #FFFFFF;
        font-weight: 700;
        border-color: #103F35;
    }
    .page-link-custom.disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    /* ========================================================
       DETAIL VIEW STYLES (UC-01 Detail Pengajuan Auditor)
       ======================================================== */
    .detail-summary-card {
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 10px;
        padding: 20px 24px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    .detail-summary-top {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }
    .detail-reg-num {
        font-size: 18px;
        font-weight: 700;
        color: #203B2E;
    }
    .detail-summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        padding-top: 14px;
        border-top: 1px solid #EDF1EA;
    }
    @media (max-width: 768px) {
        .detail-summary-grid {
            grid-template-columns: 1fr;
        }
    }
    .summary-info-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .summary-info-label {
        font-size: 11px;
        color: #7C8B80;
        font-weight: 500;
    }
    .summary-info-value {
        font-size: 13px;
        font-weight: 600;
        color: #203B2E;
    }

    /* Tabs Component */
    .tabs-nav {
        display: flex;
        align-items: center;
        gap: 24px;
        border-bottom: 1px solid #E3EAE5;
        margin-bottom: 20px;
        overflow-x: auto;
    }
    .tab-btn {
        padding: 12px 4px;
        background: none;
        border: none;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        color: #6A7C70;
        cursor: pointer;
        position: relative;
        white-space: nowrap;
        transition: color 0.15s;
    }
    .tab-btn:hover {
        color: #103F35;
    }
    .tab-btn.active {
        color: #103F35;
        font-weight: 700;
    }
    .tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: -1px;
        left: 0;
        right: 0;
        height: 2px;
        background-color: #B45309; /* or #103F35 */
        border-radius: 2px 2px 0 0;
    }
    .tab-pane {
        display: none;
    }
    .tab-pane.active {
        display: block;
    }

    /* Tab Content Cards */
    .detail-pane-card {
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 10px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    .pane-section-title {
        font-size: 14px;
        font-weight: 700;
        color: #203B2E;
        margin: 0 0 16px 0;
    }
    .pane-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px 24px;
    }
    @media (max-width: 600px) {
        .pane-grid-2 {
            grid-template-columns: 1fr;
        }
    }
    .field-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .field-label {
        font-size: 11px;
        color: #7C8B80;
        font-weight: 500;
    }
    .field-value {
        font-size: 13px;
        font-weight: 600;
        color: #203B2E;
    }

    /* Document Status Badges */
    .badge-status-doc {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }
    .badge-doc-tersedia {
        background-color: #EDF5EE;
        color: #41805A;
    }
    .badge-doc-tersedia::before {
        content: '';
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background-color: #41805A;
    }
    .badge-doc-perlu {
        background-color: #FEF3C7;
        color: #D97706;
    }
    .badge-doc-perlu::before {
        content: '';
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background-color: #D97706;
    }
    .badge-doc-tidak-lengkap {
        background-color: #FEE2E2;
        color: #DC2626;
    }
    .badge-doc-tidak-lengkap::before {
        content: '';
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background-color: #DC2626;
    }
    .badge-doc-belum {
        background-color: #F3F4F6;
        color: #6B7280;
    }
    .badge-doc-belum::before {
        content: '';
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background-color: #9CA3AF;
    }

    /* Detail Footer Buttons */
    .detail-action-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding-top: 12px;
        flex-wrap: wrap;
    }
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        background: #FFFFFF;
        border: 1px solid #E3EAE5;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        color: #203B2E;
        text-decoration: none;
        transition: all 0.15s;
    }
    .btn-back:hover {
        background: #F6F8F6;
        border-color: #CBD9D0;
    }
    .btn-start-exam {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 22px;
        background-color: #103F35;
        color: #FFFFFF;
        border: none;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 0.15s;
        cursor: pointer;
    }
    .btn-start-exam:hover {
        background-color: #0B2B24;
    }
    .btn-start-exam.disabled {
        background-color: #E5EAE7;
        color: #8F9E95;
        cursor: not-allowed;
    }
    .btn-start-exam.disabled:hover {
        background-color: #E5EAE7;
    }
    .btn-disabled-sub {
        font-size: 11px;
        color: #8F9E95;
        margin-top: 5px;
        text-align: right;
    }

    /* Modal Preview Dokumen */
    .modal-backdrop-custom {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(16, 63, 53, 0.4);
        z-index: 1050;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .modal-backdrop-custom.active {
        display: flex;
    }
    .modal-box-custom {
        background: #FFFFFF;
        border-radius: 10px;
        max-width: 520px;
        width: 100%;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .modal-header-custom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid #EDF1EA;
    }
    .modal-title-custom {
        font-size: 14px;
        font-weight: 700;
        color: #203B2E;
        margin: 0;
    }
    .modal-close-btn {
        background: none;
        border: none;
        color: #7C8B80;
        cursor: pointer;
        padding: 4px;
    }
    .modal-body-custom {
        padding: 20px;
        font-size: 12px;
        color: #203B2E;
    }
    .modal-footer-custom {
        padding: 12px 20px;
        background: #F9FAF9;
        border-top: 1px solid #EDF1EA;
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }
</style>
@endsection

@section('content')

@if($viewMode === 'index')
    {{-- =========================================================
         FRAME 13: DAFTAR PENUGASAN SAYA (AUDITOR)
         ========================================================= --}}

    {{-- Top Header --}}
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Penugasan Saya</h1>
            <p class="page-subtitle">Lihat daftar pengajuan dan pantau status pemeriksaan dalam penugasan Anda.</p>
        </div>
        <div>
            <div class="auditor-pill">
                <span>Auditor: {{ $user->nama_lengkap ?? $user->name ?? 'Ahmad Fauzi' }}</span>
            </div>
        </div>
    </div>

    @if(session('success_banner'))
        <div class="alert-banner green" style="background-color: #EDF5EE; border-color: #C6E2D1; color: #166534; margin-bottom: 16px;">
            <div class="alert-icon" style="color: #166534;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
            </div>
            <div>
                <div class="alert-banner-title">{{ session('success_banner') }}</div>
            </div>
        </div>
    @endif

    @if(session('warning_banner'))
        <div class="alert-banner amber" style="background-color: #FFFBEB; border-color: #FDE68A; color: #92400E; margin-bottom: 16px;">
            <div class="alert-icon" style="color: #D97706;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                    <line x1="12" y1="9" x2="12" y2="13"></line>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
            </div>
            <div>
                <div class="alert-banner-title">{{ session('warning_banner') }}</div>
            </div>
        </div>
    @endif

    {{-- Info Notice Banner --}}
    <div class="alert-banner green">
        <div class="alert-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <path d="m9 12 2 2 4-4"></path>
            </svg>
        </div>
        <div>
            Hanya menampilkan pengajuan yang ditugaskan kepada Anda. Data pengajuan hanya dapat dilihat, tidak dapat diedit.
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('auditor.penugasan') }}" class="filter-form-grid">
            {{-- Cari Pengajuan --}}
            <div class="filter-group">
                <label class="filter-label">Cari penugasan</label>
                <div class="filter-input-wrap">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text" name="search" value="{{ $search }}" class="filter-input" placeholder="Cari nomor pengajuan atau nama pelaku usaha...">
                </div>
            </div>

            {{-- Status Pemeriksaan --}}
            <div class="filter-group">
                <label class="filter-label">Status pemeriksaan</label>
                <select name="status" class="filter-select" onchange="this.form.submit()">
                    <option value="" {{ empty($statusFilter) || $statusFilter === 'Semua status' ? 'selected' : '' }}>Semua status</option>
                    <option value="Menunggu Verifikasi" {{ $statusFilter === 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="Ditugaskan" {{ $statusFilter === 'Ditugaskan' ? 'selected' : '' }}>Ditugaskan</option>
                    <option value="Sedang Diperiksa" {{ $statusFilter === 'Sedang Diperiksa' ? 'selected' : '' }}>Sedang Diperiksa</option>
                    <option value="Perlu Perbaikan" {{ $statusFilter === 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                    <option value="Selesai" {{ $statusFilter === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            {{-- Tanggal Penugasan --}}
            <div class="filter-group">
                <label class="filter-label">Tanggal penugasan</label>
                <select name="tanggal" class="filter-select" onchange="this.form.submit()">
                    <option value="" {{ empty($tanggalFilter) || $tanggalFilter === 'Semua tanggal' ? 'selected' : '' }}>Semua tanggal</option>
                    <option value="hari_ini" {{ $tanggalFilter === 'hari_ini' ? 'selected' : '' }}>Hari ini</option>
                    <option value="7_hari" {{ $tanggalFilter === '7_hari' ? 'selected' : '' }}>7 hari terakhir</option>
                    <option value="30_hari" {{ $tanggalFilter === '30_hari' ? 'selected' : '' }}>30 hari terakhir</option>
                </select>
            </div>

            {{-- Tombol Atur Ulang --}}
            <div>
                <a href="{{ route('auditor.penugasan') }}" class="btn-reset-filter">Atur Ulang</a>
            </div>
        </form>
    </div>

    {{-- Main Table Card --}}
    <div class="main-card">
        <div class="main-card-header">
            <div class="main-card-title-group">
                <h2 class="main-card-title">Daftar Penugasan</h2>
                <span class="pill-count">{{ $filteredCount }}</span>
            </div>
            <div class="main-card-meta">
                @if(!empty($search) || (!empty($statusFilter) && $statusFilter !== 'Semua status') || (!empty($tanggalFilter) && $tanggalFilter !== 'Semua tanggal'))
                    {{ $filteredCount }} hasil pencarian
                @else
                    Terbaru berdasarkan tanggal penugasan
                @endif
            </div>
        </div>

        @if($penugasanList->isNotEmpty())
            {{-- Tabel Daftar Penugasan --}}
            <div class="table-container">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Nomor Pengajuan</th>
                            <th>Nama Pelaku Usaha</th>
                            <th>Produk</th>
                            <th>Tanggal Penugasan</th>
                            <th>Status</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($penugasanList as $item)
                            <tr>
                                <td class="nomor-pengajuan-cell">{{ $item->nomor_pengajuan }}</td>
                                <td>{{ $item->nama_usaha }}</td>
                                <td>{{ $item->nama_produk ?? '-' }}</td>
                                <td>{{ \App\Http\Controllers\AuditorPenugasanController::formatTanggalSingkat($item->tanggal_penugasan) }}</td>
                                <td>
                                    @php
                                        $statusClass = 'pill-menunggu-verifikasi';
                                        if ($item->status_pengajuan === 'Ditugaskan') {
                                            $statusClass = 'pill-ditugaskan';
                                        } elseif ($item->status_pengajuan === 'Sedang Diperiksa') {
                                            $statusClass = 'pill-sedang-diperiksa';
                                        } elseif ($item->status_pengajuan === 'Perlu Perbaikan') {
                                            $statusClass = 'pill-perlu-perbaikan';
                                        } elseif ($item->status_pengajuan === 'Selesai') {
                                            $statusClass = 'pill-selesai';
                                        }
                                    @endphp
                                    <span class="status-pill {{ $statusClass }}">
                                        <span class="status-dot"></span>
                                        {{ $item->status_pengajuan }}
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <a href="{{ route('auditor.penugasan.show', $item->id_penugasan) }}" class="btn-table-action">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination Bar --}}
            <div class="pagination-bar">
                <div>
                    Menampilkan {{ $penugasanList->firstItem() }}–{{ $penugasanList->lastItem() }} dari {{ $totalPenugasan }} penugasan Anda
                </div>
                <div class="pagination-links">
                    {{-- Previous Page Link --}}
                    @if ($penugasanList->onFirstPage())
                        <span class="page-link-custom disabled">Sebelumnya</span>
                    @else
                        <a href="{{ $penugasanList->previousPageUrl() }}" class="page-link-custom">Sebelumnya</a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($penugasanList->getUrlRange(1, $penugasanList->lastPage()) as $page => $url)
                        @if ($page == $penugasanList->currentPage())
                            <span class="page-link-custom active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-link-custom">{{ $page }}</a>
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($penugasanList->hasMorePages())
                        <a href="{{ $penugasanList->nextPageUrl() }}" class="page-link-custom">Berikutnya</a>
                    @else
                        <span class="page-link-custom disabled">Berikutnya</span>
                    @endif
                </div>
            </div>

        @elseif(!empty($search) || (!empty($statusFilter) && $statusFilter !== 'Semua status') || (!empty($tanggalFilter) && $tanggalFilter !== 'Semua tanggal'))
            {{-- FRAME 13.1: HASIL PENCARIAN TIDAK DITEMUKAN --}}
            <div class="table-container">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Nomor Pengajuan</th>
                            <th>Nama Pelaku Usaha</th>
                            <th>Produk</th>
                            <th>Tanggal Penugasan</th>
                            <th>Status</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
            <div class="empty-state-container">
                <div class="empty-state-icon-circle">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
                <h3 class="empty-state-title">Hasil pencarian tidak ditemukan</h3>
                <p class="empty-state-desc">
                    Tidak ada penugasan yang cocok dengan "{{ $search }}".<br>
                    Coba kata kunci lain atau atur ulang pencarian dan filter Anda.
                </p>
                <a href="{{ route('auditor.penugasan') }}" class="btn-action-primary">
                    Atur Ulang Pencarian
                </a>
            </div>
            <div class="pagination-bar">
                <div>
                    Menampilkan 0 hasil dari {{ $totalPenugasan }} penugasan Anda
                </div>
            </div>

        @else
            {{-- FRAME 13.2: BELUM ADA PENUGASAN --}}
            <div class="empty-state-container" style="padding: 68px 24px;">
                <div class="empty-state-icon-circle">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                </div>
                <h3 class="empty-state-title">Belum ada penugasan</h3>
                <p class="empty-state-desc">
                    Anda belum memiliki penugasan pemeriksaan pengajuan sertifikasi halal. Penugasan baru akan muncul di sini setelah diberikan oleh Admin LPH.
                </p>
            </div>
            <div class="pagination-bar">
                <div>
                    Menampilkan 0 dari 0 penugasan Anda
                </div>
            </div>
        @endif
    </div>

@elseif($viewMode === 'detail')
    {{-- =========================================================
         FRAME 13.3 & 13.4: DETAIL PENGAJUAN AUDITOR
         ========================================================= --}}

    {{-- Breadcrumb --}}
    <div class="breadcrumb-row">
        <a href="{{ route('auditor.penugasan') }}">Penugasan Saya</a>
        <span class="breadcrumb-separator">/</span>
        <span>Detail Pengajuan</span>
    </div>

    {{-- Page Header --}}
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Detail Pengajuan Auditor</h1>
            <p class="page-subtitle">Informasi lengkap pengajuan sertifikasi halal untuk keperluan pemeriksaan.</p>
        </div>
        <div>
            <div class="badge-readonly">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                <span>Akses hanya-baca</span>
            </div>
        </div>
    </div>

    {{-- Alert Notification Banner --}}
    @if(!$isDataComplete)
        {{-- Frame 13.4: Incomplete warning alert --}}
        <div class="alert-banner amber">
            <div class="alert-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                    <line x1="12" y1="9" x2="12" y2="13"></line>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
            </div>
            <div>
                <div class="alert-banner-title">Data atau dokumen belum lengkap. Pemeriksaan ditunda.</div>
                <div class="alert-banner-sub">
                    Terdapat dokumen persyaratan yang berstatus Tidak Lengkap atau Belum Tersedia. Hubungi Admin LPH atau tunggu pembaruan dari pelaku usaha.
                </div>
            </div>
        </div>
    @else
        {{-- Frame 13.3: Complete info banner --}}
        <div class="alert-banner green">
            <div class="alert-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
            </div>
            <div>
                <div class="alert-banner-sub" style="font-weight: 500; color: #203B2E;">
                    Data pengajuan hanya dapat dilihat, tidak dapat diedit. Dokumen tersedia untuk pratinjau.
                </div>
            </div>
        </div>
    @endif

    {{-- Ringkasan Pengajuan Card --}}
    <div class="detail-summary-card">
        <div class="detail-summary-top">
            <div class="detail-reg-num">{{ $penugasan->nomor_pengajuan }}</div>
            @php
                $statusClass = 'pill-menunggu-verifikasi';
                if ($penugasan->status_pengajuan === 'Ditugaskan') {
                    $statusClass = 'pill-ditugaskan';
                } elseif ($penugasan->status_pengajuan === 'Sedang Diperiksa') {
                    $statusClass = 'pill-sedang-diperiksa';
                } elseif ($penugasan->status_pengajuan === 'Perlu Perbaikan') {
                    $statusClass = 'pill-perlu-perbaikan';
                } elseif ($penugasan->status_pengajuan === 'Selesai') {
                    $statusClass = 'pill-selesai';
                }
            @endphp
            <span class="status-pill {{ $statusClass }}">
                <span class="status-dot"></span>
                {{ $penugasan->status_pengajuan }}
            </span>
        </div>

        <div class="detail-summary-grid">
            <div class="summary-info-item">
                <span class="summary-info-label">Nama Usaha</span>
                <span class="summary-info-value">{{ $penugasan->nama_usaha }}</span>
            </div>
            <div class="summary-info-item">
                <span class="summary-info-label">Tanggal Penugasan</span>
                <span class="summary-info-value">
                    {{ \App\Http\Controllers\AuditorPenugasanController::formatTanggalPanjang($penugasan->tanggal_penugasan) }}
                </span>
            </div>
            <div class="summary-info-item">
                <span class="summary-info-label">Auditor yang Ditugaskan</span>
                <span class="summary-info-value">{{ $user->nama_lengkap ?? $user->name ?? 'Ahmad Fauzi' }}</span>
            </div>
        </div>
    </div>

    {{-- Tabs Navigation --}}
    <div class="tabs-nav">
        <button type="button" class="tab-btn active" id="tab-btn-usaha" onclick="switchTab('usaha')">
            Data Usaha
        </button>
        <button type="button" class="tab-btn" id="tab-btn-produk" onclick="switchTab('produk')">
            Data Produk
        </button>
        <button type="button" class="tab-btn" id="tab-btn-bahan" onclick="switchTab('bahan')">
            Data Bahan
        </button>
        <button type="button" class="tab-btn" id="tab-btn-dokumen" onclick="switchTab('dokumen')">
            Dokumen
            @if(!$isDataComplete)
                <span style="display:inline-block; width:6px; height:6px; background:#D97706; border-radius:50%; margin-left:4px; vertical-align:middle;"></span>
            @endif
        </button>
    </div>

    {{-- Tab Pane 1: Data Usaha --}}
    <div class="tab-pane active" id="tab-pane-usaha">
        <div class="detail-pane-card">
            <div class="pane-grid-2">
                <div class="field-group">
                    <span class="field-label">Nama Usaha</span>
                    <span class="field-value">{{ $penugasan->nama_usaha }}</span>
                </div>
                <div class="field-group">
                    <span class="field-label">Penanggung Jawab</span>
                    <span class="field-value">{{ $penugasan->nama_penanggung_jawab }}</span>
                </div>
                <div class="field-group">
                    <span class="field-label">Nomor Telepon</span>
                    <span class="field-value">{{ $penugasan->no_telepon_usaha ?? '-' }}</span>
                </div>
                <div class="field-group">
                    <span class="field-label">Alamat</span>
                    <span class="field-value">{{ $penugasan->alamat_usaha ?? '-' }}</span>
                </div>
                <div class="field-group">
                    <span class="field-label">NIB</span>
                    <span class="field-value">{{ $penugasan->nib ?? '-' }}</span>
                </div>
                <div class="field-group">
                    <span class="field-label">Skala Usaha</span>
                    <span class="field-value">{{ $penugasan->skala_usaha ?? '-' }}</span>
                </div>
                <div class="field-group">
                    <span class="field-label">Email</span>
                    <span class="field-value">{{ $penugasan->email_usaha ?? '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Tab Pane 2: Data Produk --}}
    <div class="tab-pane" id="tab-pane-produk">
        <div class="detail-pane-card">
            @if($produkList->isNotEmpty())
                @foreach($produkList as $index => $prod)
                    <div style="{{ $index > 0 ? 'margin-top: 24px; padding-top: 24px; border-top: 1px solid #EDF1EA;' : '' }}">
                        <h4 class="pane-section-title">Produk #{{ $index + 1 }}: {{ $prod->nama_produk }}</h4>
                        <div class="pane-grid-2">
                            <div class="field-group">
                                <span class="field-label">Nama Produk</span>
                                <span class="field-value">{{ $prod->nama_produk }}</span>
                            </div>
                            <div class="field-group">
                                <span class="field-label">Merek Dagang</span>
                                <span class="field-value">{{ $prod->merek_dagang ?? '-' }}</span>
                            </div>
                            <div class="field-group">
                                <span class="field-label">Jenis Produk</span>
                                <span class="field-value">{{ $prod->jenis_produk ?? '-' }}</span>
                            </div>
                            <div class="field-group">
                                <span class="field-label">Varian Produk</span>
                                <span class="field-value">{{ $prod->varian_produk ?? '-' }}</span>
                            </div>
                            <div class="field-group">
                                <span class="field-label">Kemasan & Berat Bersih</span>
                                <span class="field-value">{{ $prod->kemasan_berat_bersih ?? '-' }}</span>
                            </div>
                            <div class="field-group">
                                <span class="field-label">Lokasi Produksi</span>
                                <span class="field-value">{{ $prod->lokasi_produksi ?? '-' }}</span>
                            </div>
                            <div class="field-group" style="grid-column: span 2;">
                                <span class="field-label">Deskripsi</span>
                                <span class="field-value" style="font-weight: 400; line-height: 1.6;">{{ $prod->deskripsi ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div style="text-align: center; color: #6A7C70; padding: 24px;">
                    Belum ada data produk untuk pengajuan ini.
                </div>
            @endif
        </div>
    </div>

    {{-- Tab Pane 3: Data Bahan --}}
    <div class="tab-pane" id="tab-pane-bahan">
        <div class="main-card">
            <div class="table-container">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nama Bahan</th>
                            <th>Pemasok</th>
                            <th>Jenis Bahan</th>
                            <th>Status Halal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bahanList as $index => $bahan)
                            <tr>
                                <td style="color: #7C8B80;">{{ $index + 1 }}</td>
                                <td style="font-weight: 600;">{{ $bahan->nama_bahan }}</td>
                                <td>{{ $bahan->merek_produsen ?? '-' }}</td>
                                <td>
                                    <span style="display: inline-block; padding: 2px 8px; background: #F3F6F4; border-radius: 4px; font-size: 11px; font-weight: 500; color: #203B2E;">
                                        {{ $bahan->jenis_bahan ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $ket = trim((string) ($bahan->keterangan ?? ''));
                                        $ketLower = mb_strtolower($ket);
                                        if (($penugasan->status_pengajuan ?? '') === 'Selesai' || str_contains($ketLower, 'sesuai') || str_contains($ketLower, 'halal terverifikasi')) {
                                            $statusText = 'Sesuai';
                                            $statusBg = '#EDF5EE';
                                            $statusColor = '#1B6B46';
                                        } elseif (str_contains($ketLower, 'perlu') || str_contains($ketLower, 'tidak')) {
                                            $statusText = 'Perlu Verifikasi';
                                            $statusBg = '#FAF2DE';
                                            $statusColor = '#89661E';
                                        } else {
                                            $statusText = 'Menunggu Verifikasi';
                                            $statusBg = '#FAF2DE';
                                            $statusColor = '#89661E';
                                        }
                                    @endphp
                                    <span style="display: inline-block; padding: 3px 9px; border-radius: 6px; font-size: 11px; font-weight: 600; background-color: {{ $statusBg }}; color: {{ $statusColor }};">
                                        {{ $statusText }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; color: #6A7C70; padding: 32px;">
                                    Belum ada bahan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Tab Pane 4: Dokumen --}}
    <div class="tab-pane" id="tab-pane-dokumen">
        <div class="main-card">
            <div class="table-container">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Nama Dokumen</th>
                            <th>Status</th>
                            <th>Format / Ukuran</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dokumenList as $doc)
                            <tr>
                                <td style="font-weight: 600;">{{ $doc->nama_dokumen }}</td>
                                <td>
                                    @php
                                        $badgeDocClass = 'badge-doc-belum';
                                        if ($doc->status_dokumen === 'Tersedia') {
                                            $badgeDocClass = 'badge-doc-tersedia';
                                        } elseif ($doc->status_dokumen === 'Perlu Diperbarui') {
                                            $badgeDocClass = 'badge-doc-perlu';
                                        } elseif ($doc->status_dokumen === 'Tidak Lengkap') {
                                            $badgeDocClass = 'badge-doc-tidak-lengkap';
                                        }
                                    @endphp
                                    <span class="badge-status-doc {{ $badgeDocClass }}">
                                        {{ $doc->status_dokumen }}
                                    </span>
                                </td>
                                <td>
                                    @if($doc->ukuran_file)
                                        PDF • {{ $doc->ukuran_file > 1024 ? number_format($doc->ukuran_file / 1024, 1) . ' MB' : $doc->ukuran_file . ' KB' }}
                                    @elseif($doc->status_dokumen === 'Tersedia')
                                        PDF • 1.2 MB
                                    @else
                                        -
                                    @endif
                                </td>
                                <td style="text-align: right;">
                                    @if($doc->status_dokumen === 'Tersedia' || !empty($doc->nama_file))
                                        <button type="button" class="btn-table-action" onclick="openPreviewModal('{{ addslashes($doc->nama_dokumen) }}', '{{ addslashes($doc->nama_file ?? 'dokumen_' . $doc->id_dokumen . '.pdf') }}', '{{ $doc->status_dokumen }}')">
                                            Pratinjau
                                        </button>
                                    @else
                                        <span style="color: #9CA3AF; font-size: 11px;">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; color: #6A7C70; padding: 32px;">
                                    Belum ada data dokumen persyaratan pengajuan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Detail Footer Actions --}}
    <div class="detail-action-bar">
        <div>
            <a href="{{ route('auditor.penugasan') }}" class="btn-back">
                ← Kembali ke Penugasan
            </a>
        </div>
        <div>
            @if($isDataComplete)
                {{-- Frame 13.3: Tombol Aktif Mulai Pemeriksaan --}}
                <form action="{{ route('auditor.pemeriksaan.mulai', $penugasan->id_penugasan) }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-start-exam">
                        Mulai Pemeriksaan →
                    </button>
                </form>
            @else
                {{-- Frame 13.4: Tombol Nonaktif Mulai Pemeriksaan --}}
                <div style="text-align: right;">
                    <button type="button" class="btn-start-exam disabled" disabled>
                        Mulai Pemeriksaan
                    </button>
                    <div class="btn-disabled-sub">
                        Tombol aktif setelah data dan dokumen lengkap.
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Modal Pratinjau Dokumen --}}
    <div class="modal-backdrop-custom" id="previewModal">
        <div class="modal-box-custom">
            <div class="modal-header-custom">
                <h3 class="modal-title-custom" id="modalDocTitle">Pratinjau Dokumen</h3>
                <button type="button" class="modal-close-btn" onclick="closePreviewModal()">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <div class="modal-body-custom">
                <div style="background: #F7FAF8; border: 1px solid #E3EAE5; border-radius: 8px; padding: 16px; margin-bottom: 16px; display: flex; align-items: center; gap: 12px;">
                    <div style="width: 40px; height: 40px; border-radius: 6px; background: #E9EFEA; display: flex; align-items: center; justify-content: center; color: #103F35;">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                        </svg>
                    </div>
                    <div>
                        <div id="modalFileName" style="font-weight: 600; font-size: 13px; color: #203B2E;">dokumen.pdf</div>
                        <div id="modalFileStatus" style="font-size: 11px; color: #6A7C70; margin-top: 2px;">Status: Tersedia</div>
                    </div>
                </div>
                <p style="margin: 0; color: #6A7C70; font-size: 12px; line-height: 1.5;">
                    Dokumen ini diunggah oleh pelaku usaha sebagai kelengkapan persyaratan sertifikasi halal. Auditor memiliki akses hanya-lihat untuk melakukan pemeriksaan awal kesesuaian dokumen.
                </p>
            </div>
            <div class="modal-footer-custom">
                <button type="button" class="btn-table-action" onclick="closePreviewModal()">Tutup</button>
            </div>
        </div>
    </div>

@elseif($viewMode === 'not_found')
    {{-- =========================================================
         STATE: DATA PENUGASAN TIDAK DITEMUKAN
         ========================================================= --}}
    <div class="main-card" style="margin-top: 32px;">
        <div class="empty-state-container" style="padding: 72px 24px;">
            <div class="empty-state-icon-circle">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
            </div>
            <h3 class="empty-state-title">Penugasan Tidak Ditemukan</h3>
            <p class="empty-state-desc">
                Pengajuan tidak ditemukan atau Anda tidak memiliki akses ke penugasan ini karena bukan ditugaskan kepada Anda.
            </p>
            <a href="{{ route('auditor.penugasan') }}" class="btn-action-primary">
                ← Kembali ke Penugasan
            </a>
        </div>
    </div>

@elseif($viewMode === 'error')
    {{-- =========================================================
         STATE: TERJADI KESALAHAN SISTEM
         ========================================================= --}}
    <div class="main-card" style="margin-top: 32px;">
        <div class="empty-state-container" style="padding: 72px 24px;">
            <div class="empty-state-icon-circle" style="background: #FEE2E2; color: #DC2626;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="7.86 2 16.14 2 22 7.86 22 16.14 16.14 22 7.86 22 2 16.14 2 7.86 7.86 2"></polygon>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
            </div>
            <h3 class="empty-state-title">Gagal Memuat Data</h3>
            <p class="empty-state-desc">
                Terjadi kesalahan saat memproses data penugasan auditor.<br>
                {{ $errorMessage ?? 'Silakan segarkan halaman atau hubungi pengelola sistem.' }}
            </p>
            <a href="{{ route('auditor.penugasan') }}" class="btn-action-primary">
                Coba Lagi
            </a>
        </div>
    </div>
@endif

@endsection

@section('extra-js')
<script>
    function switchTab(tabId) {
        // Hapus active dari semua tombol tab & pane
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));

        // Aktifkan tab yang dipilih
        const activeBtn = document.getElementById('tab-btn-' + tabId);
        const activePane = document.getElementById('tab-pane-' + tabId);

        if (activeBtn) activeBtn.classList.add('active');
        if (activePane) activePane.classList.add('active');
    }

    function openPreviewModal(docTitle, fileName, docStatus) {
        document.getElementById('modalDocTitle').innerText = docTitle;
        document.getElementById('modalFileName').innerText = fileName;
        document.getElementById('modalFileStatus').innerText = 'Status: ' + docStatus;
        document.getElementById('previewModal').classList.add('active');
    }

    function closePreviewModal() {
        document.getElementById('previewModal').classList.remove('active');
    }

    // Tangani escape key untuk modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closePreviewModal();
        }
    });

    // Inisialisasi tab berdasarkan hash atau query URL jika ada
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const tabParam = urlParams.get('tab');
        if (tabParam && ['usaha', 'produk', 'bahan', 'dokumen'].includes(tabParam)) {
            switchTab(tabParam);
        }
    });
</script>
@endsection
