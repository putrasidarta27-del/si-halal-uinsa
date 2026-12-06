<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Auditor • SI-HALAL LPH UINSA</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-green: #103F35;
            --accent-gold: #D3AF61;
            --bg-light: #F5F8F7;
            --text-dark: #1B3529;
            --text-muted: #6A7C70;
            --border-light: #E4EAE6;
            --border-input: #DCE5DE;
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
        }

        /* Two Column Container */
        .login-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* Left Column: Identitas LPH UINSA */
        .identity-panel {
            width: 640px;
            background-color: var(--primary-green);
            color: #FFFFFF;
            padding: 64px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            flex-shrink: 0;
        }

        .brand-box {
            display: flex;
            align-items: flex-start;
            gap: 17px;
        }

        .gold-accent-vertical {
            width: 3px;
            height: 53px;
            background-color: var(--accent-gold);
            border-radius: 2px;
            flex-shrink: 0;
            margin-top: 3px;
        }

        .brand-title {
            font-size: 28px;
            font-weight: 700;
            line-height: 42px;
            color: #FFFFFF;
        }

        .brand-subtitle {
            font-size: 12px;
            font-weight: 500;
            line-height: 18px;
            color: #BDD0C8;
        }

        .hero-box {
            margin: auto 0;
            padding-top: 40px;
            padding-bottom: 40px;
        }

        .gold-accent-horizontal {
            width: 44px;
            height: 3px;
            background-color: var(--accent-gold);
            border-radius: 1px;
            margin-bottom: 26px;
        }

        .hero-eyebrow {
            font-size: 11px;
            font-weight: 600;
            line-height: 18px;
            letter-spacing: 0.1em;
            color: var(--accent-gold);
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .hero-headline {
            font-size: 39px;
            font-weight: 600;
            line-height: 53px;
            color: #FFFFFF;
            margin-bottom: 24px;
        }

        .hero-tagline {
            font-size: 16px;
            font-weight: 400;
            line-height: 25px;
            color: #BDD0C8;
        }

        .footer-box {
            border-top: 1px solid #31594C;
            padding-top: 22px;
        }

        .footer-primary {
            font-size: 12px;
            font-weight: 500;
            line-height: 18px;
            color: #BDD0C8;
        }

        .footer-secondary {
            font-size: 11px;
            font-weight: 400;
            line-height: 17px;
            color: #9BB8A9;
            margin-top: 4px;
        }

        /* Right Column: Register Form */
        .form-panel {
            flex: 1;
            background-color: var(--bg-light);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            position: relative;
        }

        .register-card {
            width: 100%;
            max-width: 660px;
            background-color: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        }

        .card-gold-accent {
            width: 28px;
            height: 3px;
            background-color: var(--accent-gold);
            border-radius: 1px;
            margin-bottom: 13px;
        }

        .card-title {
            font-size: 26px;
            font-weight: 700;
            line-height: 36px;
            color: #1B3529;
            margin-bottom: 4px;
        }

        .card-subtitle {
            font-size: 13px;
            font-weight: 400;
            line-height: 20px;
            color: var(--text-muted);
            margin-bottom: 24px;
        }

        /* Alert Validation (Frame 01.3) */
        .alert-validation-header {
            background-color: #FEF2F2;
            border: 1px solid #FCA5A5;
            color: #991B1B;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 500;
            line-height: 18px;
            margin-bottom: 20px;
        }

        /* 2-Column Grid for Form Inputs */
        .form-grid-2col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 24px;
        }
        @media (max-width: 640px) {
            .form-grid-2col {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 500;
            color: #334D3B;
        }

        .form-input {
            width: 100%;
            height: 44px;
            border: 1px solid var(--border-input);
            border-radius: 8px;
            padding: 0 14px;
            font-size: 13px;
            font-family: inherit;
            color: #203B2E;
            background-color: #FFFFFF;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        .form-input::placeholder {
            color: #7B897E;
        }

        .form-input:focus {
            border-color: #103F35;
            box-shadow: 0 0 0 3px rgba(16, 63, 53, 0.08);
        }

        .form-input.is-invalid {
            border-color: #DC2626;
        }

        .form-select {
            width: 100%;
            height: 44px;
            border: 1px solid var(--border-input);
            border-radius: 8px;
            padding: 0 14px;
            font-size: 13px;
            font-family: inherit;
            color: #203B2E;
            background-color: #FFFFFF;
            outline: none;
            cursor: pointer;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        .form-select:focus {
            border-color: #103F35;
            box-shadow: 0 0 0 3px rgba(16, 63, 53, 0.08);
        }

        .form-select.is-invalid {
            border-color: #DC2626;
        }

        .field-error-text {
            color: #DC2626;
            font-size: 11px;
            font-weight: 500;
            line-height: 14px;
        }

        .btn-submit {
            width: 100%;
            height: 48px;
            background-color: var(--primary-green);
            border: none;
            border-radius: 8px;
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.15s, transform 0.05s;
            font-family: inherit;
        }

        .btn-submit:hover {
            background-color: #0c332b;
        }

        .btn-submit:active {
            transform: scale(0.99);
        }

        .login-back-link {
            text-align: center;
            margin-top: 16px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .login-back-link a {
            color: var(--primary-green);
            font-weight: 600;
            text-decoration: none;
        }

        .login-back-link a:hover {
            text-decoration: underline;
        }

        /* Success State (Frame 01.2) */
        .success-box-content {
            text-align: center;
            padding: 16px 8px;
        }

        .success-icon-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: #EDF5EE;
            color: #103F35;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px auto;
        }

        .success-title {
            font-size: 22px;
            font-weight: 700;
            color: #1B3529;
            margin-bottom: 8px;
        }

        .success-sub {
            font-size: 13px;
            font-weight: 500;
            color: #6A7C70;
            margin-bottom: 12px;
        }

        .success-desc {
            font-size: 12px;
            color: #7C8B80;
            line-height: 1.5;
            max-width: 440px;
            margin: 0 auto 28px auto;
        }

        .panel-copyright {
            margin-top: 32px;
            font-size: 11px;
            font-weight: 400;
            line-height: 17px;
            color: #7C8B80;
            text-align: center;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .identity-panel {
                width: 440px;
                padding: 40px;
            }
            .hero-headline {
                font-size: 30px;
                line-height: 42px;
            }
        }

        @media (max-width: 820px) {
            .login-container {
                flex-direction: column;
            }
            .identity-panel {
                width: 100%;
                padding: 40px 24px;
            }
            .hero-box {
                padding: 24px 0;
            }
            .form-panel {
                padding: 32px 16px;
            }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <!-- Left Panel: Identitas LPH UINSA -->
        <div class="identity-panel">
            <!-- Brand Header -->
            <div class="brand-box">
                <div class="gold-accent-vertical"></div>
                <div>
                    <div class="brand-title">LPH UINSA</div>
                    <div class="brand-subtitle">UIN Sunan Ampel Surabaya</div>
                </div>
            </div>

            <!-- Hero Section -->
            <div class="hero-box">
                <div class="gold-accent-horizontal"></div>
                <div class="hero-eyebrow">LEMBAGA PEMERIKSA HALAL</div>
                <h1 class="hero-headline">Sistem Informasi<br>Pendampingan dan<br>Sertifikasi Halal</h1>
                <p class="hero-tagline">UIN Sunan Ampel Surabaya</p>
            </div>

            <!-- Footer Identitas -->
            <div class="footer-box">
                <div class="footer-primary">Sistem internal LPH UINSA</div>
                <div class="footer-secondary">Pendampingan dan pemeriksaan halal</div>
            </div>
        </div>

        <!-- Right Panel: Formulir Registrasi / Sukses -->
        <div class="form-panel">
            <div class="register-card">
                @if (session('registered') || (isset($registered) && $registered))
                    {{-- =========================================================
                         FRAME 01.2: PENDAFTARAN BERHASIL DIKIRIM
                         ========================================================= --}}
                    <div class="success-box-content">
                        <div class="success-icon-circle">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </div>

                        <h2 class="success-title">Pendaftaran Berhasil Dikirim</h2>
                        <div class="success-sub">Akun Anda menunggu persetujuan Admin LPH.</div>
                        <p class="success-desc">
                            Anda dapat masuk setelah akun diaktifkan. Silakan menunggu proses verifikasi data oleh Admin LPH.
                        </p>
                        @if (session('no_registrasi_auditor'))
                            <div style="margin: 0 0 20px; padding: 12px; border: 1px solid #D5DFD8; border-radius: 8px; background: #F7FAF8; color: #203B2E; font-size: 13px;">
                                No. registrasi auditor Anda: <strong>{{ session('no_registrasi_auditor') }}</strong>
                            </div>
                        @endif

                        <a href="{{ route('login.auditor') }}" class="btn-submit" style="text-decoration: none;">
                            Kembali ke Halaman Masuk
                        </a>
                    </div>
                @else
                    {{-- =========================================================
                         FRAME 01.1 & 01.3: FORMULIR DAFTAR AKUN AUDITOR
                         ========================================================= --}}
                    <div class="card-gold-accent"></div>
                    <h2 class="card-title">Daftar Akun Auditor</h2>
                    <p class="card-subtitle">Akun aktif setelah disetujui Admin LPH</p>

                    @if ($errors->any())
                        {{-- Banner Error Validasi (Frame 01.3) --}}
                        <div class="alert-validation-header">
                            Periksa kolom bertanda merah
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register.store') }}">
                        @csrf

                        <div class="form-grid-2col">
                            <!-- Nama Lengkap -->
                            <div class="form-group">
                                <label for="nama" class="form-label">Nama lengkap</label>
                                <input 
                                    type="text" 
                                    id="nama" 
                                    name="nama" 
                                    class="form-input {{ $errors->has('nama') ? 'is-invalid' : '' }}" 
                                    placeholder="Masukkan nama lengkap" 
                                    value="{{ old('nama') }}" 
                                    required 
                                    autofocus
                                >
                                @if ($errors->has('nama'))
                                    <span class="field-error-text">{{ $errors->first('nama') }}</span>
                                @endif
                            </div>

                            <!-- Username -->
                            <div class="form-group">
                                <label for="username" class="form-label">Username</label>
                                <input 
                                    type="text" 
                                    id="username" 
                                    name="username" 
                                    class="form-input {{ $errors->has('username') ? 'is-invalid' : '' }}" 
                                    placeholder="Buat username" 
                                    value="{{ old('username') }}" 
                                    required
                                >
                                @if ($errors->has('username'))
                                    <span class="field-error-text">{{ $errors->first('username') }}</span>
                                @endif
                            </div>

                            <!-- Email -->
                            <div class="form-group">
                                <label for="email" class="form-label">Email</label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}" 
                                    placeholder="nama@email.com" 
                                    value="{{ old('email') }}" 
                                    required
                                >
                                @if ($errors->has('email'))
                                    <span class="field-error-text">{{ $errors->first('email') }}</span>
                                @endif
                            </div>

                            <!-- No. Telepon -->
                            <div class="form-group">
                                <label for="no_telepon" class="form-label">No. telepon</label>
                                <input 
                                    type="text" 
                                    id="no_telepon" 
                                    name="no_telepon" 
                                    class="form-input {{ $errors->has('no_telepon') ? 'is-invalid' : '' }}" 
                                    placeholder="08xxxxxxxxxx" 
                                    value="{{ old('no_telepon') }}" 
                                    required
                                >
                                @if ($errors->has('no_telepon'))
                                    <span class="field-error-text">{{ $errors->first('no_telepon') }}</span>
                                @endif
                            </div>

                            <!-- No. Registrasi Auditor -->
                            <div class="form-group">
                                <label for="no_registrasi_auditor" class="form-label">No. registrasi auditor</label>
                                <div class="form-input" aria-live="polite" style="display: flex; align-items: center; color: #6A7C70; background: #F7FAF8;">
                                    Dibuat otomatis setelah pendaftaran
                                </div>
                                <span style="font-size: 11px; color: #6A7C70;">Nomor unik akan ditampilkan setelah Anda mendaftar.</span>
                            </div>

                            <!-- Keahlian -->
                            <div class="form-group">
                                <label for="keahlian" class="form-label">Keahlian</label>
                                <select 
                                    id="keahlian" 
                                    name="keahlian" 
                                    class="form-select {{ $errors->has('keahlian') ? 'is-invalid' : '' }}" 
                                    required
                                >
                                    <option value="" disabled {{ old('keahlian') ? '' : 'selected' }}>Pilih keahlian</option>
                                    <option value="Teknologi pangan" {{ old('keahlian') === 'Teknologi pangan' ? 'selected' : '' }}>Teknologi pangan</option>
                                    <option value="Kimia / Biokimia" {{ old('keahlian') === 'Kimia / Biokimia' ? 'selected' : '' }}>Kimia / Biokimia</option>
                                    <option value="Biologi / Bioteknologi" {{ old('keahlian') === 'Biologi / Bioteknologi' ? 'selected' : '' }}>Biologi / Bioteknologi</option>
                                    <option value="Pangan dan minuman" {{ old('keahlian') === 'Pangan dan minuman' ? 'selected' : '' }}>Pangan dan minuman</option>
                                    <option value="Farmasi dan kosmetika" {{ old('keahlian') === 'Farmasi dan kosmetika' ? 'selected' : '' }}>Farmasi dan kosmetika</option>
                                    <option value="Pertanian / Peternakan" {{ old('keahlian') === 'Pertanian / Peternakan' ? 'selected' : '' }}>Pertanian / Peternakan</option>
                                    <option value="Lainnya" {{ old('keahlian') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                                @if ($errors->has('keahlian'))
                                    <span class="field-error-text">{{ $errors->first('keahlian') }}</span>
                                @endif
                            </div>

                            <div class="form-group" id="keahlianLainnyaField" style="{{ old('keahlian') === 'Lainnya' ? '' : 'display: none;' }}">
                                <label for="keahlian_lainnya" class="form-label">Keahlian lainnya</label>
                                <input
                                    type="text"
                                    id="keahlian_lainnya"
                                    name="keahlian_lainnya"
                                    class="form-input {{ $errors->has('keahlian_lainnya') ? 'is-invalid' : '' }}"
                                    placeholder="Tuliskan keahlian Anda"
                                    value="{{ old('keahlian_lainnya') }}"
                                    maxlength="100"
                                    {{ old('keahlian') === 'Lainnya' ? 'required' : '' }}
                                >
                                @if ($errors->has('keahlian_lainnya'))
                                    <span class="field-error-text">{{ $errors->first('keahlian_lainnya') }}</span>
                                @endif
                            </div>

                            <!-- Password -->
                            <div class="form-group">
                                <label for="password" class="form-label">Password</label>
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password" 
                                    class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}" 
                                    placeholder="Minimal 8 karakter" 
                                    required
                                >
                                @if ($errors->has('password'))
                                    <span class="field-error-text">{{ $errors->first('password') }}</span>
                                @endif
                            </div>

                            <!-- Konfirmasi Password -->
                            <div class="form-group">
                                <label for="konfirmasi_password" class="form-label">Konfirmasi password</label>
                                <input 
                                    type="password" 
                                    id="konfirmasi_password" 
                                    name="konfirmasi_password" 
                                    class="form-input {{ $errors->has('konfirmasi_password') || $errors->has('password') ? 'is-invalid' : '' }}" 
                                    placeholder="Ulangi password" 
                                    required
                                >
                                @if ($errors->has('konfirmasi_password'))
                                    <span class="field-error-text">{{ $errors->first('konfirmasi_password') }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- Tombol Submit Daftar -->
                        <button type="submit" class="btn-submit">
                            Daftar
                        </button>

                        <!-- Link Kembali ke Halaman Masuk -->
                        <div class="login-back-link">
                            Sudah punya akun? <a href="{{ route('login.auditor') }}">Masuk</a>
                        </div>
                    </form>
                @endif
            </div>

            <div class="panel-copyright">
                © 2026 LPH UIN Sunan Ampel Surabaya
            </div>
        </div>
    </div>

<script>
    const keahlianSelect = document.getElementById('keahlian');
    const keahlianLainnyaField = document.getElementById('keahlianLainnyaField');
    const keahlianLainnyaInput = document.getElementById('keahlian_lainnya');

    if (keahlianSelect && keahlianLainnyaField && keahlianLainnyaInput) {
        const toggleKeahlianLainnya = () => {
            const showField = keahlianSelect.value === 'Lainnya';
            keahlianLainnyaField.style.display = showField ? '' : 'none';
            keahlianLainnyaInput.required = showField;
        };

        keahlianSelect.addEventListener('change', toggleKeahlianLainnya);
        toggleKeahlianLainnya();
    }
</script>
</body>
</html>
