<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Show login form.
     */
    public function showAdminLoginForm()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === 'Admin LPH') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'Auditor') {
                return redirect()->route('auditor.dashboard');
            }
        }

        return view('auth.login', ['loginRole' => 'admin']);
    }

    public function showAuditorLoginForm()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === 'Admin LPH') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'Auditor') {
                return redirect()->route('auditor.dashboard');
            }
        }

        return view('auth.login', ['loginRole' => 'auditor']);
    }

    /**
     * Handle login submission.
     */
    public function loginAdmin(Request $request)
    {
        return $this->authenticate($request, 'Admin LPH');
    }

    public function loginAuditor(Request $request)
    {
        return $this->authenticate($request, 'Auditor');
    }

    private function authenticate(Request $request, string $expectedRole)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginInput = trim($request->input('login'));
        $password = $request->input('password');

        $isEmail = filter_var($loginInput, FILTER_VALIDATE_EMAIL);
        $user = User::where($isEmail ? 'email' : 'username', $loginInput)->first();

        // Pesan password salah tetap seperti semula
        if (!$user || !Hash::check($password, $user->password_hash)) {
            return back()
                ->withErrors(['login' => 'Username/email atau password yang Anda masukkan salah.'])
                ->withInput($request->only('login'));
        }

        if ($user->role !== $expectedRole) {
            return back()
                ->withErrors(['login' => 'Akun ini tidak terdaftar untuk halaman masuk tersebut.'])
                ->withInput($request->only('login'));
        }

        // 3. Login: tolak bila status_aktif = 0 atau status_verifikasi bukan 'Disetujui'
        // 'Menunggu' = banner 01.4 ("Akun Anda belum diaktifkan oleh Admin LPH.")
        if ($user->status_verifikasi === 'Menunggu') {
            return back()
                ->with('account_pending', 'Akun Anda belum diaktifkan oleh Admin LPH.')
                ->withErrors(['login' => 'Akun Anda belum diaktifkan oleh Admin LPH.'])
                ->withInput($request->only('login'));
        }

        // 'Ditolak' = "Pendaftaran akun Anda ditolak. Hubungi Admin LPH."
        if ($user->status_verifikasi === 'Ditolak') {
            return back()
                ->withErrors(['login' => 'Pendaftaran akun Anda ditolak. Hubungi Admin LPH.'])
                ->withInput($request->only('login'));
        }

        // status_aktif 0 bila Disetujui = "Akun dinonaktifkan."
        if (!$user->status_aktif) {
            return back()
                ->withErrors(['login' => 'Akun dinonaktifkan.'])
                ->withInput($request->only('login'));
        }

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->role === 'Admin LPH') {
            return redirect()->intended(route('admin.dashboard'));
        } elseif ($user->role === 'Auditor') {
            return redirect()->intended(route('auditor.dashboard'));
        }

        return redirect('/');
    }

    /**
     * Show registration form for Auditor.
     */
    public function showRegister()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === 'Admin LPH') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'Auditor') {
                return redirect()->route('auditor.dashboard');
            }
        }

        return view('auth.register');
    }

    /**
     * Handle Auditor registration submission.
     */
    public function register(Request $request)
    {
        // Validasi server-side bahasa Indonesia (username dan email unik)
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|max:100|unique:users,email',
            'no_telepon' => 'required|string|max:20',
            'keahlian' => ['required', 'string', 'max:100'],
            'keahlian_lainnya' => ['required_if:keahlian,Lainnya', 'nullable', 'string', 'max:100'],
            'password' => 'required|string|min:8|same:konfirmasi_password',
            'konfirmasi_password' => 'required|string',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'no_telepon.required' => 'No. telepon wajib diisi.',
            'keahlian.required' => 'Keahlian wajib dipilih.',
            'keahlian_lainnya.required_if' => 'Keahlian lainnya wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Minimal 8 karakter.',
            'password.same' => 'Konfirmasi password tidak sama.',
            'konfirmasi_password.required' => 'Konfirmasi password wajib diisi.',
        ]);

        $nomorRegistrasiAuditor = DB::transaction(function () use ($request) {
            $auditor = User::create([
                'nama' => trim($request->input('nama')),
                'username' => trim($request->input('username')),
                'email' => trim($request->input('email')),
                'password_hash' => Hash::make($request->input('password')),
                'role' => 'Auditor',
                'no_telepon' => trim($request->input('no_telepon')),
                'kode_auditor' => null,
                'no_registrasi_auditor' => null,
                'keahlian' => trim($request->input('keahlian')) === 'Lainnya'
                    ? trim($request->input('keahlian_lainnya'))
                    : trim($request->input('keahlian')),
                'ketersediaan' => 'Tersedia',
                'status_aktif' => 0,
                'status_verifikasi' => 'Menunggu',
            ]);

            $sequence = (int) $auditor->id_user;
            do {
                $nomorRegistrasi = sprintf('AUD-%s-%04d', now()->format('Y'), $sequence++);
            } while (DB::table('users')
                ->where('no_registrasi_auditor', $nomorRegistrasi)
                ->where('id_user', '!=', $auditor->id_user)
                ->exists());

            $auditor->no_registrasi_auditor = $nomorRegistrasi;
            $auditor->save();

            return $nomorRegistrasi;
        });

        // Tampilkan view sukses 01.2
        return redirect()->route('register')
            ->with('registered', true)
            ->with('no_registrasi_auditor', $nomorRegistrasiAuditor);
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request)
    {
        $role = Auth::user()->role;
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($role === 'Auditor' ? 'login.auditor' : 'login.admin');
    }

    /**
     * Tampilkan halaman Sesi Telah Berakhir (Gambar 23.1).
     */
    public function sesiBerakhir()
    {
        return view('auth.sesi-berakhir');
    }
}
