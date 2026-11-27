@php
    $currentUser = Auth::user();
    $role = $currentUser->role ?? 'Admin LPH';

    $defaultHeaderTitle = ($role === 'Admin LPH') ? 'Dashboard' : 'Dashboard Auditor';
    $defaultHeaderSub = ($role === 'Admin LPH') 
        ? 'Administrasi pendampingan & sertifikasi halal' 
        : 'Pendampingan dan sertifikasi halal • Ruang Auditor';

    if (request()->routeIs('admin.dashboard')) {
        $defaultPageTitle = 'Dashboard';
    } elseif (request()->routeIs('auditor.dashboard')) {
        $defaultPageTitle = 'Dashboard Auditor';
    } elseif (request()->routeIs('admin.sinkronisasi*')) {
        $defaultPageTitle = 'Sinkronisasi SiHalal';
    } elseif (request()->routeIs('admin.pengajuan*')) {
        $defaultPageTitle = 'Data Pengajuan';
    } elseif (request()->routeIs('admin.dokumen*')) {
        $defaultPageTitle = 'Dokumen Pengajuan';
    } elseif (request()->routeIs('admin.pembayaran*')) {
        $defaultPageTitle = 'Verifikasi Pembayaran';
    } elseif (request()->routeIs('admin.penugasan*')) {
        $defaultPageTitle = 'Penugasan Auditor';
    } elseif (request()->routeIs('admin.monitoring*')) {
        $defaultPageTitle = 'Monitoring Pemeriksaan';
    } elseif (request()->routeIs('admin.riwayat*')) {
        $defaultPageTitle = 'Riwayat Revisi';
    } elseif (request()->routeIs('admin.notifikasi*')) {
        $defaultPageTitle = 'Notifikasi';
    } elseif (request()->routeIs('admin.laporan*')) {
        $defaultPageTitle = 'Laporan Pemeriksaan';
    } elseif (request()->routeIs('admin.administrasi*')) {
        $defaultPageTitle = 'Data Administrasi';
    } elseif (request()->routeIs('admin.akun*')) {
        $defaultPageTitle = 'Verifikasi Akun';
    } elseif (request()->routeIs('auditor.penugasan*')) {
        $defaultPageTitle = 'Penugasan Saya';
    } elseif (request()->routeIs('auditor.pemeriksaan*')) {
        $defaultPageTitle = 'Proses Pemeriksaan';
    } elseif (request()->routeIs('auditor.catatan*')) {
        $defaultPageTitle = 'Catatan Perbaikan';
    } elseif (request()->routeIs('auditor.revisi*') || request()->routeIs('auditor.ulang*')) {
        $defaultPageTitle = 'Pemeriksaan Ulang';
    } elseif (request()->routeIs('auditor.riwayat*')) {
        $defaultPageTitle = 'Riwayat Revisi';
    } elseif (request()->routeIs('auditor.laporan*')) {
        $defaultPageTitle = 'Laporan Pemeriksaan';
    } elseif (request()->routeIs('auditor.notifikasi*')) {
        $defaultPageTitle = 'Notifikasi';
    } else {
        $rawTitle = trim($__env->yieldContent('title', ''));
        if (!empty($rawTitle)) {
            $parts = explode('•', $rawTitle);
            $defaultPageTitle = trim($parts[0]);
        } else {
            $defaultPageTitle = $defaultHeaderTitle;
        }
    }

    $customHeaderTitle = trim($__env->yieldContent('header_title'));
    if (empty($customHeaderTitle)) {
        $customHeaderTitle = trim($__env->yieldContent('page_title'));
    }
    $headerTitleText = !empty($customHeaderTitle) ? $customHeaderTitle : $defaultPageTitle;

    $customHeaderSub = trim($__env->yieldContent('header_subtitle'));
    if (empty($customHeaderSub)) {
        $customHeaderSub = trim($__env->yieldContent('page_subtitle'));
    }
    $headerSubText = !empty($customHeaderSub) ? $customHeaderSub : $defaultHeaderSub;

    $unreadNotificationsCount = $unreadNotifications ?? (auth()->check() ? \Illuminate\Support\Facades\DB::table('notifikasi')
        ->where('id_penerima', auth()->id())
        ->where('sudah_dibaca', 0)
        ->count() : 0);
@endphp

<header class="header">
    <div class="header-title-box">
        <h1>{{ $headerTitleText }}</h1>
        <p>{{ $headerSubText }}</p>
    </div>

    <div class="header-actions">
        <!-- Search Bar -->
        <form class="header-search" method="GET" action="{{ $role === 'Admin LPH' ? route('admin.pengajuan') : route('auditor.penugasan') }}">
            <img src="{{ asset('images/icon-search.svg') }}" alt="Cari" width="18" height="18">
            <input type="text" name="search" placeholder="{{ $role === 'Admin LPH' ? 'Cari pengajuan atau pelaku usaha...' : 'Cari penugasan saya...' }}" value="{{ request('search') }}">
        </form>

        <!-- Notification Bell -->
        <a href="{{ $role === 'Admin LPH' ? route('admin.notifikasi') : route('auditor.notifikasi') }}" class="header-bell" title="Notifikasi ({{ $unreadNotificationsCount }} belum dibaca)" style="text-decoration: none;">
            <img src="{{ asset('images/icon-bell.svg') }}" alt="Notifikasi" width="23" height="23">
            @if($unreadNotificationsCount > 0)
                <span class="header-bell-dot"></span>
            @endif
        </a>

        <!-- Vertical Divider -->
        <div class="header-divider"></div>

        <!-- User Profile Dropdown Toggle -->
        <div class="header-profile" id="profileToggle">
            <div class="header-avatar">
                @if ($role === 'Admin LPH')
                    <img src="{{ asset('images/admin-avatar.svg') }}" alt="Avatar" width="38" height="38">
                @else
                    <img src="{{ asset('images/auditor-avatar.svg') }}" alt="Avatar" width="38" height="38">
                @endif
            </div>
            <div class="header-user-info">
                <span class="header-user-name">{{ $currentUser->nama }}</span>
                <span class="header-user-role">{{ $role === 'Admin LPH' ? 'Administrator' : 'Auditor' }}</span>
            </div>
            <div class="header-chevron">
                <img src="{{ asset('images/icon-chevron.svg') }}" alt="Chevron" width="17" height="17">
            </div>

            <!-- Profile Dropdown Content -->
            <div class="profile-dropdown" id="profileDropdown">
                <div class="profile-dropdown-header">
                    <div style="font-weight: 600; font-size: 13px; color: #1B3529;">{{ $currentUser->nama }}</div>
                    <div style="font-size: 11px; color: #6A7C70;">{{ $currentUser->email }}</div>
                    <div style="margin-top: 4px; display: inline-block; font-size: 10px; font-weight: 600; padding: 2px 6px; border-radius: 4px; background: #EFF4EE; color: #2B6948;">
                        {{ $currentUser->role }}
                    </div>
                </div>

                <form id="globalLogoutForm" method="POST" action="{{ route('logout') }}" style="display: none;">
                    @csrf
                </form>

                <button type="button" class="profile-dropdown-item" onclick="openLogoutModal()">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    <span>Keluar (Logout)</span>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- Modal Konfirmasi Keluar (Gambar 23) -->
<div class="modal-logout-backdrop" id="modalLogoutBackdrop" style="display: none;">
    <div class="modal-logout-card">
        <div class="modal-logout-tag">KONFIRMASI KELUAR</div>
        <h3 class="modal-logout-title">Keluar dari Sistem?</h3>
        <p class="modal-logout-desc">
            Anda akan keluar dari akun {{ ($currentUser->role ?? 'Auditor') === 'Admin LPH' ? 'Admin' : 'Auditor' }} LPH UINSA. Pastikan pekerjaan Anda sudah disimpan sebelum keluar.
        </p>

        <div class="modal-logout-userbox">
            <strong>{{ $currentUser->nama ?? 'Pengguna' }} • {{ ($currentUser->role ?? 'Auditor') === 'Admin LPH' ? 'Admin' : 'Auditor' }} LPH UINSA</strong>
        </div>

        <div class="modal-logout-actions">
            <button type="button" class="btn-logout-batal" onclick="closeLogoutModal()">Batal</button>
            <button type="button" class="btn-logout-keluar" onclick="submitLogoutForm()">Keluar</button>
        </div>
    </div>
</div>

<style>
    .modal-logout-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background-color: rgba(16, 63, 53, 0.45);
        backdrop-filter: blur(2px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }
    .modal-logout-card {
        background: #FFFFFF;
        border-radius: 12px;
        width: 100%;
        max-width: 480px;
        padding: 32px 32px 28px 32px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        border: 1px solid #E3EAE5;
        animation: modalFadeIn 0.2s ease-out;
    }
    @keyframes modalFadeIn {
        from { opacity: 0; transform: translateY(-10px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    .modal-logout-tag {
        color: #B45309;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-bottom: 8px;
    }
    .modal-logout-title {
        color: #203B2E;
        font-size: 20px;
        font-weight: 700;
        margin: 0 0 12px 0;
    }
    .modal-logout-desc {
        color: #4B5563;
        font-size: 13px;
        line-height: 1.5;
        margin: 0 0 18px 0;
    }
    .modal-logout-userbox {
        background-color: #F8FAF9;
        border: 1px solid #E5EBE7;
        border-radius: 8px;
        padding: 12px 18px;
        color: #203B2E;
        font-size: 13px;
        margin-bottom: 24px;
    }
    .modal-logout-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
    }
    .btn-logout-batal {
        background: #FFFFFF;
        border: 1px solid #D1D5DB;
        color: #374151;
        font-size: 13px;
        font-weight: 600;
        padding: 9px 22px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .btn-logout-batal:hover {
        background: #F3F4F6;
        border-color: #9CA3AF;
    }
    .btn-logout-keluar {
        background: #103F35;
        border: 1px solid #103F35;
        color: #FFFFFF;
        font-size: 13px;
        font-weight: 600;
        padding: 9px 24px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .btn-logout-keluar:hover {
        background: #0B2B24;
        border-color: #0B2B24;
    }
</style>

<script>
    function openLogoutModal() {
        const modal = document.getElementById('modalLogoutBackdrop');
        if (modal) {
            modal.style.display = 'flex';
        }
        const profileDropdown = document.getElementById('profileDropdown');
        if (profileDropdown) {
            profileDropdown.classList.remove('show');
        }
    }

    function closeLogoutModal() {
        const modal = document.getElementById('modalLogoutBackdrop');
        if (modal) {
            modal.style.display = 'none';
        }
    }

    function submitLogoutForm() {
        const form = document.getElementById('globalLogoutForm');
        if (form) {
            form.submit();
        }
    }

    document.addEventListener('click', function(e) {
        const modal = document.getElementById('modalLogoutBackdrop');
        if (modal && e.target === modal) {
            closeLogoutModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeLogoutModal();
        }
    });
</script>
