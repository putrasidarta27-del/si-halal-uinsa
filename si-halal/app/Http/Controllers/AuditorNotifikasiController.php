<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuditorNotifikasiController extends Controller
{
    /**
     * Format tanggal singkat (mis. 21 Nov 2026)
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
     * Format jam WIB (mis. 09.45 WIB)
     */
    public static function formatJamWib($date)
    {
        if (!$date) return '';
        $c = Carbon::parse($date);
        return $c->format('H.i') . ' WIB';
    }

    /**
     * Format tanggal dan jam lengkap (mis. 21 November 2026 • 09.45 WIB)
     */
    public static function formatWaktuLengkap($date)
    {
        if (!$date) return '-';
        $c = Carbon::parse($date);
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $month = $months[$c->month] ?? $c->format('F');
        return $c->format('d') . ' ' . $month . ' ' . $c->format('Y') . ' • ' . $c->format('H.i') . ' WIB';
    }

    /**
     * Mapping kategori ENUM database ke label desain tampilan (Aturan #1)
     */
    public static function getKategoriLabel($kategoriEnum)
    {
        $map = [
            'Penugasan Auditor' => 'Penugasan Baru',
            'Perubahan Status Pemeriksaan' => 'Perubahan Status',
            'Dokumen Revisi Diterima' => 'Dokumen Revisi Diterima',
            'Catatan Perbaikan' => 'Catatan Perbaikan',
        ];

        return $map[$kategoriEnum] ?? $kategoriEnum;
    }

    /**
     * Helper untuk mengambil jumlah notifikasi belum dibaca milik auditor yang login (Aturan #5)
     */
    protected function getUnreadCount($userId)
    {
        return DB::table('notifikasi')
            ->where('id_penerima', $userId)
            ->where('sudah_dibaca', 0)
            ->count();
    }

    /**
     * 1. Daftar Notifikasi Auditor (Frame 22, Frame 22.2, Frame 22.3)
     */
    public function index(Request $request)
    {
        $userId = Auth::id();
        $user = Auth::user();

        try {
            // Hitung kartu ringkasan untuk notifikasi milik auditor yang login
            $totalNotifikasi = DB::table('notifikasi')
                ->where('id_penerima', $userId)
                ->count();

            $unreadCount = DB::table('notifikasi')
                ->where('id_penerima', $userId)
                ->where('sudah_dibaca', 0)
                ->count();

            $kategoriFilter = trim($request->query('kategori', ''));
            $statusFilter = trim($request->query('status', ''));

            // Kondisi 22.2: Belum ada notifikasi
            if ($totalNotifikasi === 0 && empty($kategoriFilter) && empty($statusFilter)) {
                return view('auditor.notifikasi', [
                    'viewMode' => 'empty',
                    'user' => $user,
                    'unreadNotifications' => 0,
                    'totalNotifikasi' => 0,
                    'unreadCount' => 0,
                ]);
            }

            // Query daftar notifikasi milik auditor yang login
            $query = DB::table('notifikasi')
                ->leftJoin('pengajuan', 'notifikasi.id_pengajuan', '=', 'pengajuan.id_pengajuan')
                ->leftJoin('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
                ->where('notifikasi.id_penerima', $userId)
                ->select(
                    'notifikasi.*',
                    'pengajuan.nomor_pengajuan',
                    'pengajuan.status_pengajuan',
                    'pelaku_usaha.nama_usaha'
                );

            // Filter Kategori (menggunakan nilai ENUM asli di database)
            $validKategori = [
                'Penugasan Auditor',
                'Perubahan Status Pemeriksaan',
                'Dokumen Revisi Diterima',
                'Catatan Perbaikan'
            ];
            if (!empty($kategoriFilter) && in_array($kategoriFilter, $validKategori)) {
                $query->where('notifikasi.kategori', $kategoriFilter);
            }

            // Filter Status Baca
            if ($statusFilter === 'Belum dibaca' || $statusFilter === 'belum_dibaca') {
                $query->where('notifikasi.sudah_dibaca', 0);
            } elseif ($statusFilter === 'Sudah dibaca' || $statusFilter === 'sudah_dibaca') {
                $query->where('notifikasi.sudah_dibaca', 1);
            }

            $filteredCount = (clone $query)->count();

            // Urut terbaru ditampilkan lebih dahulu
            $notifikasiList = $query
                ->orderBy('notifikasi.waktu_dibuat', 'desc')
                ->orderBy('notifikasi.id_notifikasi', 'desc')
                ->get();

            return view('auditor.notifikasi', [
                'viewMode' => 'index',
                'user' => $user,
                'unreadNotifications' => $unreadCount,
                'totalNotifikasi' => $totalNotifikasi,
                'unreadCount' => $unreadCount,
                'notifikasiList' => $notifikasiList,
                'filteredCount' => $filteredCount,
                'kategoriFilter' => $kategoriFilter,
                'statusFilter' => $statusFilter,
                'validKategori' => $validKategori,
            ]);

        } catch (\Throwable $e) {
            // Kondisi 22.3: Gagal dimuat (try-catch)
            return view('auditor.notifikasi', [
                'viewMode' => 'error',
                'user' => $user,
                'unreadNotifications' => '—',
                'errorMessage' => $e->getMessage(),
            ]);
        }
    }

    /**
     * 2. Detail Notifikasi (Frame 22.1)
     */
    public function show($id)
    {
        $userId = Auth::id();
        $user = Auth::user();

        try {
            // Cari notifikasi berdasarkan ID dan pastikan milik auditor yang login (Aturan #4)
            $notifikasi = DB::table('notifikasi')
                ->leftJoin('pengajuan', 'notifikasi.id_pengajuan', '=', 'pengajuan.id_pengajuan')
                ->leftJoin('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
                ->where('notifikasi.id_notifikasi', $id)
                ->where('notifikasi.id_penerima', $userId)
                ->select(
                    'notifikasi.*',
                    'pengajuan.nomor_pengajuan',
                    'pengajuan.status_pengajuan',
                    'pelaku_usaha.nama_usaha',
                    DB::raw("(SELECT nama_produk FROM produk WHERE produk.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as nama_produk")
                )
                ->first();

            // Bila notifikasi bukan milik auditor login atau tidak ditemukan (Aturan #4)
            if (!$notifikasi) {
                return redirect()->route('auditor.notifikasi')
                    ->with('error', 'Notifikasi tidak ditemukan atau Anda tidak memiliki akses.');
            }

            // Tandai sudah_dibaca = 1 dan waktu_dibaca = sekarang (Aturan #2)
            if ($notifikasi->sudah_dibaca == 0) {
                DB::table('notifikasi')
                    ->where('id_notifikasi', $notifikasi->id_notifikasi)
                    ->where('id_penerima', $userId)
                    ->update([
                        'sudah_dibaca' => 1,
                        'waktu_dibaca' => Carbon::now(),
                    ]);
                $notifikasi->sudah_dibaca = 1;
                $notifikasi->waktu_dibaca = Carbon::now();
            }

            // Ambil penugasan terkait untuk tombol "Lihat Pengajuan"
            $penugasan = null;
            if ($notifikasi->id_pengajuan) {
                $penugasan = DB::table('penugasan')
                    ->where('id_pengajuan', $notifikasi->id_pengajuan)
                    ->where('id_auditor', $userId)
                    ->first();
            }

            $unreadCount = $this->getUnreadCount($userId);

            return view('auditor.notifikasi', [
                'viewMode' => 'detail',
                'user' => $user,
                'unreadNotifications' => $unreadCount,
                'notifikasi' => $notifikasi,
                'penugasan' => $penugasan,
            ]);

        } catch (\Throwable $e) {
            // Kondisi 22.3: Gagal dimuat (try-catch)
            return view('auditor.notifikasi', [
                'viewMode' => 'error',
                'user' => $user,
                'unreadNotifications' => '—',
                'errorMessage' => $e->getMessage(),
            ]);
        }
    }

    /**
     * 3. Tandai Satu Notifikasi Sudah Dibaca
     */
    public function tandaiDibaca($id)
    {
        $userId = Auth::id();

        DB::table('notifikasi')
            ->where('id_notifikasi', $id)
            ->where('id_penerima', $userId)
            ->update([
                'sudah_dibaca' => 1,
                'waktu_dibaca' => Carbon::now(),
            ]);

        return redirect()->back();
    }

    /**
     * 4. Tandai Semua Notifikasi Sudah Dibaca (Aturan #2)
     */
    public function tandaiSemuaDibaca(Request $request)
    {
        $userId = Auth::id();

        DB::table('notifikasi')
            ->where('id_penerima', $userId)
            ->where('sudah_dibaca', 0)
            ->update([
                'sudah_dibaca' => 1,
                'waktu_dibaca' => Carbon::now(),
            ]);

        return redirect()->route('auditor.notifikasi')
            ->with('success', 'Semua notifikasi telah ditandai sebagai sudah dibaca.');
    }
}
