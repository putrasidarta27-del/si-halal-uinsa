<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesi Telah Berakhir • SI-HALAL</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-green: #103F35;
            --primary-dark: #1D4B3D;
            --active-green: #285B47;
            --accent-gold: #D3AF61;
            --accent-gold-light: #FAF2DE;
            --accent-gold-text: #997323;
            --bg-light: #F5F8F7;
            --bg-card: #FFFFFF;
            --border-card: #E4EAE6;
            --border-light: #E5EBE6;
            --border-row: #EDF1EA;
            --text-dark: #1B3529;
            --text-title: #203D2E;
            --text-regular: #203B2E;
            --text-muted: #6A7C70;
            --text-muted-light: #7B897E;
            --text-sidebar-muted: #BDD0C8;
            --text-sidebar-nav: #C5D6CE;
            --font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--bg-light);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            -webkit-font-smoothing: antialiased;
            overflow: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* Sidebar Styling (Background Mockup) */
        .sidebar {
            width: 248px;
            background-color: var(--primary-green);
            color: #FFFFFF;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            z-index: 10;
            user-select: none;
        }

        .sidebar-header {
            padding: 25px 24px 20px 24px;
            display: flex;
            align-items: flex-start;
            gap: 13px;
        }

        .sidebar-gold-bar {
            width: 3px;
            height: 45px;
            background-color: var(--accent-gold);
            border-radius: 2px;
            flex-shrink: 0;
            margin-top: 4px;
        }

        .sidebar-brand-title {
            font-size: 23px;
            font-weight: 700;
            line-height: 33px;
            color: #FFFFFF;
        }

        .sidebar-brand-sub {
            font-size: 10px;
            font-weight: 500;
            line-height: 15px;
            color: var(--text-sidebar-muted);
        }

        .sidebar-divider {
            height: 1px;
            background-color: rgba(255, 255, 255, 0.08);
            margin: 0 24px 18px 24px;
        }

        .sidebar-section-title {
            font-size: 11px;
            font-weight: 600;
            color: #8CA89B;
            padding: 0 24px;
            margin-bottom: 12px;
            letter-spacing: 0.5px;
        }

        .sidebar-nav {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 0 12px;
        }

        .sidebar-nav-item {
            border-radius: 8px;
            transition: all 0.2s;
            position: relative;
        }

        .sidebar-nav-item a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-sidebar-nav);
        }

        .sidebar-nav-item.active {
            background-color: var(--active-green);
        }

        .sidebar-nav-item.active a {
            color: #FFFFFF;
            font-weight: 600;
        }

        .active-indicator {
            position: absolute;
            left: 0;
            top: 6px;
            bottom: 6px;
            width: 3px;
            background-color: var(--accent-gold);
            border-radius: 0 2px 2px 0;
        }

        .sidebar-nav-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0.85;
        }

        .sidebar-nav-badge {
            margin-left: auto;
            background-color: #D5B467;
            color: #183F31;
            font-size: 11px;
            font-weight: 700;
            padding: 1px 7px;
            border-radius: 5px;
        }

        .sidebar-bottom {
            padding: 16px;
            margin-top: auto;
        }

        .sidebar-help-card {
            background-color: var(--primary-dark);
            border-radius: 10px;
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            margin-bottom: 12px;
        }

        .sidebar-help-top {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 6px;
        }

        .sidebar-help-title {
            font-size: 12px;
            font-weight: 600;
            color: #FFFFFF;
        }

        .sidebar-help-sub {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11px;
            color: #B7CFC1;
        }

        .sidebar-user-card {
            background-color: #FFFFFF;
            border-radius: 8px;
            padding: 8px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .sidebar-footer-text {
            font-size: 10px;
            color: #9BB8A9;
            padding: 0 8px;
            text-align: center;
        }

        /* Main Wrapper (Background Mockup) */
        .main-wrapper {
            margin-left: 248px;
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            filter: blur(1px);
            user-select: none;
            opacity: 0.85;
        }

        .header {
            height: 88px;
            background-color: var(--bg-card);
            border-bottom: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
        }

        .header-title-box h1 {
            font-size: 20px;
            font-weight: 700;
            color: #1B3529;
        }

        .header-title-box p {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .header-search {
            position: relative;
            width: 260px;
        }

        .header-search input {
            width: 100%;
            height: 38px;
            background-color: var(--bg-light);
            border: 1px solid var(--border-light);
            border-radius: 8px;
            padding: 0 12px 0 36px;
            font-size: 13px;
        }

        .header-search img {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0.6;
        }

        .header-bell {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            border: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #FFFFFF;
        }

        .header-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 6px 10px;
            border-radius: 8px;
            border: 1px solid var(--border-light);
            background-color: #FFFFFF;
        }

        .header-user-name {
            font-size: 13px;
            font-weight: 600;
            color: #1B3529;
            display: block;
        }

        .header-user-role {
            font-size: 11px;
            color: var(--text-muted);
            display: block;
        }

        .main-content {
            padding: 32px;
            background-color: var(--bg-light);
            flex: 1;
        }

        .welcome-title {
            font-size: 22px;
            font-weight: 700;
            color: #1B3529;
        }

        .welcome-sub {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-top: 24px;
        }

        .stat-card {
            background-color: #FFFFFF;
            border: 1px solid var(--border-card);
            border-radius: 10px;
            padding: 18px 20px;
            display: flex;
            justify-content: space-between;
        }

        .stat-label {
            font-size: 12px;
            color: var(--text-muted);
        }

        .stat-number {
            font-size: 26px;
            font-weight: 700;
            color: #1B3529;
            margin-top: 6px;
        }

        .stat-sub {
            font-size: 11px;
            color: var(--text-muted-light);
            margin-top: 4px;
        }

        /* Overlay & Modal (Gambar 23.1) */
        .modal-sesi-backdrop {
            position: fixed;
            inset: 0;
            background-color: rgba(16, 63, 53, 0.45);
            backdrop-filter: blur(2px);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-sesi-card {
            background-color: #FFFFFF;
            border-radius: 12px;
            width: 100%;
            max-width: 480px;
            padding: 32px 30px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.25), 0 10px 10px -5px rgba(0, 0, 0, 0.1);
            animation: modalFadeIn 0.2s ease-out;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: scale(0.96) translateY(-8px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .modal-sesi-tag {
            font-size: 11px;
            font-weight: 700;
            color: #B45309;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .modal-sesi-title {
            font-size: 20px;
            font-weight: 700;
            color: #1B3529;
            margin-bottom: 8px;
            line-height: 1.3;
        }

        .modal-sesi-desc {
            font-size: 13px;
            color: #4B5563;
            line-height: 1.5;
            margin-bottom: 20px;
        }

        .modal-sesi-userbox {
            background-color: #F9FAFB;
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            padding: 13px 18px;
            margin-bottom: 24px;
            font-size: 13px;
            font-weight: 600;
            color: #1F2937;
        }

        .modal-sesi-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .btn-masuk-kembali {
            background-color: #103F35;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 24px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
        }

        .btn-masuk-kembali:hover {
            background-color: #164E41;
            transform: translateY(-1px);
        }

        .btn-masuk-kembali:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>

    <!-- Background Mockup: Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-gold-bar"></div>
            <div>
                <div class="sidebar-brand-title">LPH UINSA</div>
                <div class="sidebar-brand-sub">UIN Sunan Ampel Surabaya</div>
            </div>
        </div>

        <div class="sidebar-divider"></div>

        <div class="sidebar-section-title">RUANG KERJA AUDITOR</div>
        <ul class="sidebar-nav">
            <li class="sidebar-nav-item active">
                <a href="javascript:void(0)">
                    <div class="active-indicator"></div>
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-grid.svg') }}" alt="Dashboard" width="19" height="19">
                    </span>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="javascript:void(0)">
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-file.svg') }}" alt="Penugasan Saya" width="19" height="19">
                    </span>
                    <span>Penugasan Saya</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="javascript:void(0)">
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-monitor.svg') }}" alt="Pemeriksaan" width="19" height="19">
                    </span>
                    <span>Proses Pemeriksaan</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="javascript:void(0)">
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-history.svg') }}" alt="Riwayat Revisi" width="19" height="19">
                    </span>
                    <span>Riwayat Revisi</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="javascript:void(0)">
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-chart.svg') }}" alt="Laporan Pemeriksaan" width="19" height="19">
                    </span>
                    <span>Laporan Pemeriksaan</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="javascript:void(0)">
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-bell.svg') }}" alt="Notifikasi" width="19" height="19">
                    </span>
                    <span>Notifikasi</span>
                    <span class="sidebar-nav-badge">3</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-bottom">
            <div class="sidebar-help-card">
                <div class="sidebar-help-top">
                    <img src="{{ asset('images/icon-help.svg') }}" alt="Bantuan" width="18" height="18">
                    <span class="sidebar-help-title">Butuh bantuan?</span>
                </div>
                <div class="sidebar-help-sub">
                    <span>Hubungi pengelola sistem</span>
                    <img src="{{ asset('images/icon-arrow-sm.svg') }}" alt="Arrow" width="16" height="16">
                </div>
            </div>

            <div class="sidebar-user-card">
                <div style="width: 32px; height: 32px; border-radius: 50%; overflow: hidden; flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
                    <img src="{{ asset('images/auditor-avatar.svg') }}" alt="Avatar" width="32" height="32">
                </div>
                <div style="display: flex; flex-direction: column; overflow: hidden; line-height: 1.25;">
                    <span style="font-size: 13px; font-weight: 600; color: #1B3529;">Ahmad Fauzi</span>
                    <span style="font-size: 11px; color: #6A7C70;">Auditor</span>
                </div>
            </div>

            <div style="text-align: center; margin-bottom: 10px;">
                <span style="font-size: 11px; color: #9BB8A9;">Keluar</span>
            </div>

            <div class="sidebar-footer-text">
                Sistem internal LPH UINSA
            </div>
        </div>
    </aside>

    <!-- Background Mockup: Main Wrapper -->
    <div class="main-wrapper">
        <header class="header">
            <div class="header-title-box">
                <h1>Dashboard Auditor</h1>
                <p>Pendampingan dan sertifikasi halal • Ruang Auditor</p>
            </div>
            <div class="header-actions">
                <div class="header-search">
                    <img src="{{ asset('images/icon-search.svg') }}" alt="Cari" width="18" height="18">
                    <input type="text" placeholder="Cari penugasan saya..." readonly>
                </div>
                <div class="header-bell">
                    <img src="{{ asset('images/icon-bell.svg') }}" alt="Notifikasi" width="23" height="23">
                </div>
                <div class="header-profile">
                    <div style="width: 38px; height: 38px; border-radius: 50%; overflow: hidden;">
                        <img src="{{ asset('images/auditor-avatar.svg') }}" alt="Avatar" width="38" height="38">
                    </div>
                    <div>
                        <span class="header-user-name">Ahmad Fauzi</span>
                        <span class="header-user-role">Auditor</span>
                    </div>
                    <img src="{{ asset('images/icon-chevron.svg') }}" alt="Chevron" width="17" height="17">
                </div>
            </div>
        </header>

        <main class="main-content">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <h2 class="welcome-title">Selamat datang, Auditor Ahmad Fauzi.</h2>
                    <p class="welcome-sub">Ringkasan pemeriksaan halal untuk penugasan Anda. Hanya pengajuan yang ditugaskan kepada Anda yang ditampilkan.</p>
                </div>
                <div style="background: #FFFFFF; border: 1px solid var(--border-light); border-radius: 8px; padding: 8px 14px; font-size: 12px; color: #6A7C70; display: flex; align-items: center; gap: 8px;">
                    <img src="{{ asset('images/icon-history.svg') }}" alt="Date" width="15" height="15">
                    <span>21 November 2026</span>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Total Penugasan</div>
                        <div class="stat-number">24</div>
                        <div class="stat-sub">Termasuk 7 pemeriksaan selesai</div>
                    </div>
                    <img src="{{ asset('images/card-total.svg') }}" alt="Icon" width="40" height="40">
                </div>
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Ditugaskan</div>
                        <div class="stat-number">6</div>
                        <div class="stat-sub">2 penugasan baru hari ini</div>
                    </div>
                    <img src="{{ asset('images/card-pending.svg') }}" alt="Icon" width="40" height="40">
                </div>
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Sedang Diperiksa</div>
                        <div class="stat-number">8</div>
                        <div class="stat-sub">Pemeriksaan aktif Anda</div>
                    </div>
                    <img src="{{ asset('images/card-process.svg') }}" alt="Icon" width="40" height="40">
                </div>
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Menunggu Pemeriksaan Ulang</div>
                        <div class="stat-number">3</div>
                        <div class="stat-sub">Dokumen perbaikan telah diterima</div>
                    </div>
                    <img src="{{ asset('images/card-repeat.svg') }}" alt="Icon" width="40" height="40">
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Dialog Sesi Telah Berakhir (Gambar 23.1) -->
    <div class="modal-sesi-backdrop">
        <div class="modal-sesi-card">
            <div class="modal-sesi-tag">KEAMANAN AKUN</div>
            <h3 class="modal-sesi-title">Sesi Telah Berakhir</h3>
            <p class="modal-sesi-desc">
                Demi keamanan, sesi Anda telah berakhir. Silakan masuk kembali untuk melanjutkan pekerjaan.
            </p>

            <div class="modal-sesi-userbox">
                <strong>{{ Auth::check() ? (Auth::user()->nama . ' • ' . (Auth::user()->role === 'Admin LPH' ? 'Admin' : 'Auditor') . ' LPH UINSA') : 'Ahmad Fauzi • Auditor LPH UINSA' }}</strong>
            </div>

            <div class="modal-sesi-actions">
                <a href="{{ route('login') }}" class="btn-masuk-kembali">Masuk Kembali</a>
            </div>
        </div>
    </div>

</body>
</html>
