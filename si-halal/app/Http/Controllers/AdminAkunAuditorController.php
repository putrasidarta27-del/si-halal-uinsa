<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminAkunAuditorController extends Controller
{
    /**
     * Helper untuk mengambil jumlah notifikasi belum dibaca untuk badge sidebar Admin LPH.
     */
    protected function getUnreadNotifications($userId)
    {
        $unread = DB::table('notifikasi')
            ->where('id_penerima', $userId)
            ->where('sudah_dibaca', 0)
            ->count();

        if ($unread === 0) {
            $unread = DB::table('notifikasi')->where('sudah_dibaca', 0)->count();
        }

        return $unread;
    }

    /**
     * Format tanggal singkat (mis. 23 Nov 2026)
     */
    public static function formatTanggalSingkat($date)
    {
        if (!$date) return '-';
        $c = Carbon::parse($date);
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];
        $month = $months[$c->month] ?? $c->format('M');
        return $c->format('d') . ' ' . $month . ' ' . $c->format('Y');
    }

    /**
     * Format tanggal panjang dengan jam (mis. 23 November 2026, 09.15 WIB)
     */
    public static function formatTanggalLengkap($date)
    {
        if (!$date) return '-';
        $c = Carbon::parse($date);
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $month = $months[$c->month] ?? $c->format('F');
        return $c->format('d') . ' ' . $month . ' ' . $c->format('Y') . ', ' . $c->format('H.i') . ' WIB';
    }

    /**
     * Helper untuk membuat kode auditor unik format AUD-001 dst (lanjutkan dari tertinggi)
     */
    protected function generateKodeAuditor()
    {
        $existingCodes = DB::table('users')
            ->whereNotNull('kode_auditor')
            ->where('kode_auditor', 'LIKE', 'AUD-%')
            ->pluck('kode_auditor');

        $maxNum = 0;
        foreach ($existingCodes as $code) {
            if (preg_match('/AUD-(\d+)/i', $code, $matches)) {
                $num = (int)$matches[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }

        return sprintf('AUD-%03d', $maxNum + 1);
    }

    /**
     * 1. Halaman Daftar Verifikasi Akun Auditor (Frame 24, 24.4, 24.5, 24.6)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        try {
            // Hitung kartu ringkasan (hanya role Auditor)
            $countMenunggu = User::where('role', 'Auditor')->where('status_verifikasi', 'Menunggu')->count();
            $countDisetujui = User::where('role', 'Auditor')->where('status_verifikasi', 'Disetujui')->count();
            $countDitolak = User::where('role', 'Auditor')->where('status_verifikasi', 'Ditolak')->count();
            $totalAkun = $countMenunggu + $countDisetujui + $countDitolak;

            // Query dasar HANYA role Auditor. Akun Admin LPH tidak boleh tampil atau diubah.
            $query = User::where('role', 'Auditor');

            $search = trim($request->input('search', ''));
            $statusFilter = trim($request->input('status', ''));

            // Pencarian nama, username, email
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'LIKE', '%' . $search . '%')
                      ->orWhere('username', 'LIKE', '%' . $search . '%')
                      ->orWhere('email', 'LIKE', '%' . $search . '%')
                      ->orWhere('no_registrasi_auditor', 'LIKE', '%' . $search . '%');
                });
            }

            // Filter status_verifikasi (Menunggu, Disetujui, Ditolak)
            if (!empty($statusFilter) && $statusFilter !== 'Semua status') {
                $query->where('status_verifikasi', $statusFilter);
            }

            // Urut terbaru
            $query->orderBy('id_user', 'desc');

            $auditorList = $query->paginate(5)->withQueryString();

            return view('admin.akun-auditor', [
                'viewMode' => 'index',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'pendingAuditorCount' => $countMenunggu,
                'countMenunggu' => $countMenunggu,
                'countDisetujui' => $countDisetujui,
                'countDitolak' => $countDitolak,
                'totalAkun' => $totalAkun,
                'auditorList' => $auditorList,
                'search' => $search,
                'statusFilter' => $statusFilter,
            ]);
        } catch (\Throwable $e) {
            return view('admin.akun-auditor', [
                'viewMode' => 'error',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'pendingAuditorCount' => 0,
                'countMenunggu' => 0,
                'countDisetujui' => 0,
                'countDitolak' => 0,
                'totalAkun' => 0,
                'errorMessage' => 'Gagal memuat data verifikasi akun. Periksa koneksi Anda lalu coba lagi.',
            ]);
        }
    }

    /**
     * 2. Halaman Detail Akun Auditor (Frame 24.1)
     */
    public function show($id)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        // Hanya role Auditor. Akun Admin LPH tidak boleh tampil atau diubah.
        $auditor = User::where('role', 'Auditor')->where('id_user', $id)->first();

        if (!$auditor) {
            return redirect()->route('admin.akun')
                ->with('error', 'Data akun auditor tidak ditemukan atau Anda tidak memiliki akses.');
        }

        $countMenunggu = User::where('role', 'Auditor')->where('status_verifikasi', 'Menunggu')->count();

        return view('admin.akun-auditor', [
            'viewMode' => 'detail',
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'pendingAuditorCount' => $countMenunggu,
            'auditor' => $auditor,
        ]);
    }

    /**
     * 3. Setujui Pendaftaran Akun Auditor (Frame 24.2)
     */
    public function setujui(Request $request, $id)
    {
        $admin = Auth::user();

        // Admin tidak dapat menyetujui dirinya sendiri
        if ((int)$id === (int)$admin->id_user) {
            return redirect()->route('admin.akun')->with('error', 'Admin tidak dapat menyetujui akun sendiri.');
        }

        $auditor = User::where('role', 'Auditor')->where('id_user', $id)->first();

        if (!$auditor) {
            return redirect()->route('admin.akun')->with('error', 'Data akun auditor tidak ditemukan.');
        }

        // Hanya akun 'Menunggu' yang bisa disetujui
        if ($auditor->status_verifikasi !== 'Menunggu') {
            return redirect()->route('admin.akun')->with('error', 'Hanya akun berstatus Menunggu yang dapat disetujui.');
        }

        try {
            DB::transaction(function () use ($auditor) {
                $auditor->status_verifikasi = 'Disetujui';
                $auditor->status_aktif = 1;

                // Buat kode_auditor unik format AUD-001 dst bila masih NULL
                if (empty($auditor->kode_auditor)) {
                    $auditor->kode_auditor = $this->generateKodeAuditor();
                }

                // Ketersediaan 'Tersedia' bila NULL
                if (empty($auditor->ketersediaan)) {
                    $auditor->ketersediaan = 'Tersedia';
                }

                $auditor->save();
            });

            return redirect()->route('admin.akun')
                ->with('success', 'Akun berhasil disetujui.');
        } catch (\Throwable $e) {
            return redirect()->route('admin.akun')
                ->with('error', 'Gagal memproses persetujuan akun: ' . $e->getMessage());
        }
    }

    /**
     * 4. Tolak Pendaftaran Akun Auditor (Frame 24.3)
     */
    public function tolak(Request $request, $id)
    {
        $admin = Auth::user();

        // Admin tidak dapat menolak dirinya sendiri
        if ((int)$id === (int)$admin->id_user) {
            return redirect()->route('admin.akun')->with('error', 'Admin tidak dapat menolak akun sendiri.');
        }

        $auditor = User::where('role', 'Auditor')->where('id_user', $id)->first();

        if (!$auditor) {
            return redirect()->route('admin.akun')->with('error', 'Data akun auditor tidak ditemukan.');
        }

        // Hanya akun 'Menunggu' yang bisa ditolak
        if ($auditor->status_verifikasi !== 'Menunggu') {
            return redirect()->route('admin.akun')->with('error', 'Hanya akun berstatus Menunggu yang dapat ditolak.');
        }

        try {
            $auditor->status_verifikasi = 'Ditolak';
            $auditor->status_aktif = 0;
            $auditor->save();

            return redirect()->route('admin.akun')
                ->with('success', 'Pendaftaran akun berhasil ditolak.');
        } catch (\Throwable $e) {
            return redirect()->route('admin.akun')
                ->with('error', 'Gagal memproses penolakan akun: ' . $e->getMessage());
        }
    }
}
