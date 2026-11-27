@php
    $currentUser = Auth::user();
    $role = $currentUser->role ?? 'Admin LPH';
    $currentRoute = Route::currentRouteName();

    // Query badge counts
    $unreadNotificationsCount = $unreadNotifications ?? (\Illuminate\Support\Facades\DB::table('notifikasi')
        ->where('id_penerima', auth()->id())
        ->where('sudah_dibaca', 0)
        ->count());

    $pendingAuditorCount = $pendingAuditorCount ?? (\Illuminate\Support\Facades\DB::table('users')
        ->where('role', 'Auditor')
        ->where('status_verifikasi', 'Menunggu')
        ->count());

    // Dropdown active states for Admin
    $isAdminPengajuanOpen = request()->routeIs('admin.pengajuan*') || request()->routeIs('admin.dokumen*') || request()->routeIs('admin.pembayaran*');
    $isAdminPenugasanOpen = request()->routeIs('admin.penugasan*') || request()->routeIs('admin.monitoring*') || request()->routeIs('admin.riwayat*');

    // Dropdown active states for Auditor
    $isAuditorPemeriksaanActive = request()->routeIs('auditor.pemeriksaan*') || request()->get('status') === 'Sedang Diperiksa';
    $isAuditorCatatanActive = request()->routeIs('auditor.catatan*');
    $isAuditorUlangActive = request()->routeIs('auditor.revisi*') || request()->routeIs('auditor.ulang*') || (request()->get('status') === 'Perlu Perbaikan' && !$isAuditorCatatanActive);
    $isAuditorProsesOpen = $isAuditorPemeriksaanActive || $isAuditorCatatanActive || $isAuditorUlangActive;
@endphp

<aside class="sidebar" data-lenis-prevent>
    <!-- Brand Header -->
    <div class="sidebar-header">
        <div class="sidebar-gold-bar"></div>
        <div>
            <div class="sidebar-brand-title">LPH UINSA</div>
            <div class="sidebar-brand-sub">UIN Sunan Ampel Surabaya</div>
        </div>
    </div>

    <!-- Divider -->
    <div class="sidebar-divider"></div>

    @if ($role === 'Admin LPH')
        <!-- Admin Workspace -->
        <div class="sidebar-section-title">RUANG KERJA ADMIN</div>
        <ul class="sidebar-nav">
            <!-- 1. Dashboard -->
            <li class="sidebar-nav-item {{ $currentRoute === 'admin.dashboard' ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    @if ($currentRoute === 'admin.dashboard')
                        <div class="active-indicator"></div>
                    @endif
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-grid.svg') }}" alt="Dashboard" width="19" height="19">
                    </span>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- 2. Sinkronisasi SiHalal -->
            <li class="sidebar-nav-item {{ request()->routeIs('admin.sinkronisasi*') ? 'active' : '' }}">
                <a href="{{ route('admin.sinkronisasi') }}">
                    @if (request()->routeIs('admin.sinkronisasi*'))
                        <div class="active-indicator"></div>
                    @endif
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-sync.svg') }}" alt="Sinkronisasi" width="19" height="19">
                    </span>
                    <span>Sinkronisasi SiHalal</span>
                </a>
            </li>

            <!-- 3. Pengajuan (dropdown) -->
            <li class="sidebar-nav-item sidebar-dropdown {{ $isAdminPengajuanOpen ? 'open' : '' }}">
                <a href="javascript:void(0)" class="sidebar-dropdown-toggle" onclick="toggleSidebarDropdown(this)">
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-file.svg') }}" alt="Pengajuan" width="19" height="19">
                    </span>
                    <span>Pengajuan</span>
                    <span class="sidebar-dropdown-arrow">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </span>
                </a>
                <ul class="sidebar-submenu">
                    <!-- Data Pengajuan -->
                    <li class="sidebar-submenu-item {{ request()->routeIs('admin.pengajuan*') ? 'active' : '' }}">
                        <a href="{{ route('admin.pengajuan') }}">
                            @if (request()->routeIs('admin.pengajuan*'))
                                <div class="active-indicator"></div>
                            @endif
                            <span class="sidebar-submenu-dot {{ request()->routeIs('admin.pengajuan*') ? 'active' : '' }}"></span>
                            <span>Data Pengajuan</span>
                        </a>
                    </li>
                    <!-- Dokumen Pengajuan -->
                    <li class="sidebar-submenu-item {{ request()->routeIs('admin.dokumen*') ? 'active' : '' }}">
                        <a href="{{ route('admin.dokumen') }}">
                            @if (request()->routeIs('admin.dokumen*'))
                                <div class="active-indicator"></div>
                            @endif
                            <span class="sidebar-submenu-dot {{ request()->routeIs('admin.dokumen*') ? 'active' : '' }}"></span>
                            <span>Dokumen Pengajuan</span>
                        </a>
                    </li>
                    <!-- Verifikasi Pembayaran -->
                    <li class="sidebar-submenu-item {{ request()->routeIs('admin.pembayaran*') ? 'active' : '' }}">
                        <a href="{{ route('admin.pembayaran') }}">
                            @if (request()->routeIs('admin.pembayaran*'))
                                <div class="active-indicator"></div>
                            @endif
                            <span class="sidebar-submenu-dot {{ request()->routeIs('admin.pembayaran*') ? 'active' : '' }}"></span>
                            <span>Verifikasi Pembayaran</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- 4. Penugasan & Pemeriksaan (dropdown) -->
            <li class="sidebar-nav-item sidebar-dropdown {{ $isAdminPenugasanOpen ? 'open' : '' }}">
                <a href="javascript:void(0)" class="sidebar-dropdown-toggle" onclick="toggleSidebarDropdown(this)">
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-users.svg') }}" alt="Penugasan & Pemeriksaan" width="19" height="19">
                    </span>
                    <span>Penugasan & Pemeriksaan</span>
                    <span class="sidebar-dropdown-arrow">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </span>
                </a>
                <ul class="sidebar-submenu">
                    <!-- Penugasan Auditor -->
                    <li class="sidebar-submenu-item {{ request()->routeIs('admin.penugasan*') ? 'active' : '' }}">
                        <a href="{{ route('admin.penugasan') }}">
                            @if (request()->routeIs('admin.penugasan*'))
                                <div class="active-indicator"></div>
                            @endif
                            <span class="sidebar-submenu-dot {{ request()->routeIs('admin.penugasan*') ? 'active' : '' }}"></span>
                            <span>Penugasan Auditor</span>
                        </a>
                    </li>
                    <!-- Monitoring Pemeriksaan -->
                    <li class="sidebar-submenu-item {{ request()->routeIs('admin.monitoring*') ? 'active' : '' }}">
                        <a href="{{ route('admin.monitoring') }}">
                            @if (request()->routeIs('admin.monitoring*'))
                                <div class="active-indicator"></div>
                            @endif
                            <span class="sidebar-submenu-dot {{ request()->routeIs('admin.monitoring*') ? 'active' : '' }}"></span>
                            <span>Monitoring Pemeriksaan</span>
                        </a>
                    </li>
                    <!-- Riwayat Revisi -->
                    <li class="sidebar-submenu-item {{ request()->routeIs('admin.riwayat*') ? 'active' : '' }}">
                        <a href="{{ route('admin.riwayat') }}">
                            @if (request()->routeIs('admin.riwayat*'))
                                <div class="active-indicator"></div>
                            @endif
                            <span class="sidebar-submenu-dot {{ request()->routeIs('admin.riwayat*') ? 'active' : '' }}"></span>
                            <span>Riwayat Revisi</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- 5. Notifikasi -->
            <li class="sidebar-nav-item {{ request()->routeIs('admin.notifikasi*') ? 'active' : '' }}">
                <a href="{{ route('admin.notifikasi') }}">
                    @if (request()->routeIs('admin.notifikasi*'))
                        <div class="active-indicator"></div>
                    @endif
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-bell.svg') }}" alt="Notifikasi" width="19" height="19">
                    </span>
                    <span>Notifikasi</span>
                    @if($unreadNotificationsCount > 0)
                        <span class="sidebar-nav-badge">{{ $unreadNotificationsCount }}</span>
                    @endif
                </a>
            </li>

            <!-- 6. Laporan Pemeriksaan -->
            <li class="sidebar-nav-item {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
                <a href="{{ route('admin.laporan') }}">
                    @if (request()->routeIs('admin.laporan*'))
                        <div class="active-indicator"></div>
                    @endif
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-chart.svg') }}" alt="Laporan Pemeriksaan" width="19" height="19">
                    </span>
                    <span>Laporan Pemeriksaan</span>
                </a>
            </li>

            <!-- 7. Data Administrasi -->
            <li class="sidebar-nav-item {{ request()->routeIs('admin.administrasi*') ? 'active' : '' }}">
                <a href="{{ route('admin.administrasi') }}">
                    @if (request()->routeIs('admin.administrasi*'))
                        <div class="active-indicator"></div>
                    @endif
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-settings.svg') }}" alt="Data Administrasi" width="19" height="19">
                    </span>
                    <span>Data Administrasi</span>
                </a>
            </li>

            <!-- 8. Verifikasi Akun -->
            <li class="sidebar-nav-item {{ request()->routeIs('admin.akun*') ? 'active' : '' }}">
                <a href="{{ route('admin.akun') }}">
                    @if (request()->routeIs('admin.akun*'))
                        <div class="active-indicator"></div>
                    @endif
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-users.svg') }}" alt="Verifikasi Akun" width="19" height="19">
                    </span>
                    <span>Verifikasi Akun</span>
                    @if($pendingAuditorCount > 0)
                        <span class="sidebar-nav-badge">{{ $pendingAuditorCount }}</span>
                    @endif
                </a>
            </li>
        </ul>
    @else
        <!-- Auditor Workspace -->
        <div class="sidebar-section-title">RUANG KERJA AUDITOR</div>
        <ul class="sidebar-nav">
            <!-- 1. Dashboard -->
            <li class="sidebar-nav-item {{ $currentRoute === 'auditor.dashboard' ? 'active' : '' }}">
                <a href="{{ route('auditor.dashboard') }}">
                    @if ($currentRoute === 'auditor.dashboard')
                        <div class="active-indicator"></div>
                    @endif
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-grid.svg') }}" alt="Dashboard" width="19" height="19">
                    </span>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- 2. Penugasan Saya -->
            <li class="sidebar-nav-item {{ (request()->routeIs('auditor.penugasan*') && !$isAuditorProsesOpen) ? 'active' : '' }}">
                <a href="{{ route('auditor.penugasan') }}">
                    @if (request()->routeIs('auditor.penugasan*') && !$isAuditorProsesOpen)
                        <div class="active-indicator"></div>
                    @endif
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-file.svg') }}" alt="Penugasan Saya" width="19" height="19">
                    </span>
                    <span>Penugasan Saya</span>
                </a>
            </li>

            <!-- 3. Proses Pemeriksaan (dropdown) -->
            <li class="sidebar-nav-item sidebar-dropdown {{ $isAuditorProsesOpen ? 'open' : '' }}">
                <a href="javascript:void(0)" class="sidebar-dropdown-toggle" onclick="toggleSidebarDropdown(this)">
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-monitor.svg') }}" alt="Proses Pemeriksaan" width="19" height="19">
                    </span>
                    <span>Proses Pemeriksaan</span>
                    <span class="sidebar-dropdown-arrow">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </span>
                </a>
                <ul class="sidebar-submenu">
                    <!-- Pemeriksaan -->
                    <li class="sidebar-submenu-item {{ $isAuditorPemeriksaanActive ? 'active' : '' }}">
                        <a href="{{ route('auditor.penugasan', ['status' => 'Sedang Diperiksa']) }}">
                            @if ($isAuditorPemeriksaanActive)
                                <div class="active-indicator"></div>
                            @endif
                            <span class="sidebar-submenu-dot {{ $isAuditorPemeriksaanActive ? 'active' : '' }}"></span>
                            <span>Pemeriksaan</span>
                        </a>
                    </li>
                    <!-- Catatan Perbaikan -->
                    <li class="sidebar-submenu-item {{ $isAuditorCatatanActive ? 'active' : '' }}">
                        <a href="{{ route('auditor.penugasan', ['status' => 'Perlu Perbaikan']) }}">
                            @if ($isAuditorCatatanActive)
                                <div class="active-indicator"></div>
                            @endif
                            <span class="sidebar-submenu-dot {{ $isAuditorCatatanActive ? 'active' : '' }}"></span>
                            <span>Catatan Perbaikan</span>
                        </a>
                    </li>
                    <!-- Pemeriksaan Ulang -->
                    <li class="sidebar-submenu-item {{ $isAuditorUlangActive ? 'active' : '' }}">
                        <a href="{{ route('auditor.penugasan', ['status' => 'Perlu Perbaikan']) }}">
                            @if ($isAuditorUlangActive)
                                <div class="active-indicator"></div>
                            @endif
                            <span class="sidebar-submenu-dot {{ $isAuditorUlangActive ? 'active' : '' }}"></span>
                            <span>Pemeriksaan Ulang</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- 4. Riwayat Revisi -->
            <li class="sidebar-nav-item {{ request()->routeIs('auditor.riwayat*') ? 'active' : '' }}">
                <a href="{{ route('auditor.riwayat') }}">
                    @if (request()->routeIs('auditor.riwayat*'))
                        <div class="active-indicator"></div>
                    @endif
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-history.svg') }}" alt="Riwayat Revisi" width="19" height="19">
                    </span>
                    <span>Riwayat Revisi</span>
                </a>
            </li>

            <!-- 5. Laporan Pemeriksaan -->
            <li class="sidebar-nav-item {{ request()->routeIs('auditor.laporan*') ? 'active' : '' }}">
                <a href="{{ route('auditor.laporan') }}">
                    @if (request()->routeIs('auditor.laporan*'))
                        <div class="active-indicator"></div>
                    @endif
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-chart.svg') }}" alt="Laporan Pemeriksaan" width="19" height="19">
                    </span>
                    <span>Laporan Pemeriksaan</span>
                </a>
            </li>

            <!-- 6. Notifikasi -->
            <li class="sidebar-nav-item {{ request()->routeIs('auditor.notifikasi*') ? 'active' : '' }}">
                <a href="{{ route('auditor.notifikasi') }}">
                    @if (request()->routeIs('auditor.notifikasi*'))
                        <div class="active-indicator"></div>
                    @endif
                    <span class="sidebar-nav-icon">
                        <img src="{{ asset('images/icon-bell.svg') }}" alt="Notifikasi" width="19" height="19">
                    </span>
                    <span>Notifikasi</span>
                    @if($unreadNotificationsCount > 0)
                        <span class="sidebar-nav-badge">{{ $unreadNotificationsCount }}</span>
                    @endif
                </a>
            </li>
        </ul>
    @endif

    <!-- Bottom Help & User Profile -->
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

        <!-- User Profile Card in Sidebar -->
        <div class="sidebar-user-card">
            <div class="sidebar-user-avatar">
                @if (($role ?? 'Auditor') === 'Admin LPH')
                    <img src="{{ asset('images/admin-avatar.svg') }}" alt="Avatar" width="32" height="32">
                @else
                    <img src="{{ asset('images/auditor-avatar.svg') }}" alt="Avatar" width="32" height="32">
                @endif
            </div>
            <div class="sidebar-user-info">
                <span class="sidebar-user-name">{{ $currentUser->nama ?? ($role === 'Admin LPH' ? 'Admin LPH' : 'Ahmad Fauzi') }}</span>
                <span class="sidebar-user-role">{{ $role === 'Admin LPH' ? 'Administrator' : 'Auditor' }}</span>
            </div>
        </div>

        <!-- Keluar Link (Modal Konfirmasi Keluar yang sudah ada) -->
        <div class="sidebar-logout-box">
            <a href="javascript:void(0)" onclick="openLogoutModal()" class="sidebar-logout-link">Keluar</a>
        </div>

        <div class="sidebar-footer-text">
            Sistem internal LPH UINSA
        </div>
    </div>
</aside>

<style>
    /* Sidebar Dropdown & Submenu Styles */
    .sidebar-dropdown {
        position: relative;
    }
    .sidebar-dropdown-toggle {
        display: flex;
        align-items: center;
        width: 100%;
        cursor: pointer;
        user-select: none;
    }
    .sidebar-dropdown-arrow {
        margin-left: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-sidebar-nav);
        opacity: 0.8;
        transition: transform 0.25s ease;
    }
    .sidebar-dropdown.open .sidebar-dropdown-arrow {
        transform: rotate(180deg);
        color: #FFFFFF;
        opacity: 1;
    }
    .sidebar-submenu {
        list-style: none;
        padding: 4px 0 2px 0;
        margin: 0;
        display: none;
    }
    .sidebar-dropdown.open .sidebar-submenu {
        display: block;
    }
    .sidebar-submenu-item {
        margin-bottom: 3px;
        position: relative;
    }
    .sidebar-submenu-item a {
        display: flex;
        align-items: center;
        height: 38px;
        padding: 0 12px 0 32px;
        border-radius: 8px;
        position: relative;
        transition: all 0.15s ease-in-out;
        color: var(--text-sidebar-nav);
        font-size: 12px;
        font-weight: 500;
        line-height: 17px;
    }
    .sidebar-submenu-item a:hover {
        background-color: rgba(40, 91, 71, 0.4);
        color: #FFFFFF;
    }
    .sidebar-submenu-item.active a {
        background-color: var(--active-green);
        color: #FFFFFF;
        font-weight: 600;
    }
    .sidebar-submenu-item.active .active-indicator {
        position: absolute;
        left: 0;
        top: 9px;
        width: 3px;
        height: 20px;
        background-color: #DBB968;
        border-radius: 2px;
    }
    .sidebar-submenu-dot {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background-color: #7B9A8B;
        margin-right: 12px;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }
    .sidebar-submenu-dot.active,
    .sidebar-submenu-item.active .sidebar-submenu-dot {
        background-color: #DBB968;
        width: 6px;
        height: 6px;
        box-shadow: 0 0 6px rgba(219, 185, 104, 0.5);
    }
    
    /* User Profile Card */
    .sidebar-user-card {
        background-color: #FFFFFF;
        border-radius: 8px;
        padding: 8px 12px;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    }
    .sidebar-user-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .sidebar-user-info {
        display: flex;
        flex-direction: column;
        overflow: hidden;
        line-height: 1.25;
    }
    .sidebar-user-name {
        font-size: 13px;
        font-weight: 600;
        color: #1B3529;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .sidebar-user-role {
        font-size: 11px;
        color: #6A7C70;
    }
    .sidebar-logout-box {
        text-align: center;
        margin-bottom: 10px;
    }
    .sidebar-logout-link {
        font-size: 11px;
        color: #9BB8A9;
        text-decoration: none;
        transition: color 0.2s;
        cursor: pointer;
    }
    .sidebar-logout-link:hover {
        color: #FFFFFF;
    }

    /* Small screen responsiveness */
    @media (max-width: 900px) {
        .sidebar-dropdown-arrow,
        .sidebar-submenu {
            display: none !important;
        }
        .sidebar-user-card {
            padding: 6px !important;
            justify-content: center !important;
        }
        .sidebar-user-info,
        .sidebar-logout-box {
            display: none !important;
        }
    }
</style>

<script>
    function toggleSidebarDropdown(element) {
        const parent = element.closest('.sidebar-dropdown');
        if (parent) {
            parent.classList.toggle('open');
        }
    }
</script>
