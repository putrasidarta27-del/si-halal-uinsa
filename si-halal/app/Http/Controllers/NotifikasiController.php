<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotifikasiController extends Controller
{
    /**
     * Format tanggal dan jam ke WIB (mis. 21 Nov 2026 • 09.45 WIB)
     */
    public static function formatWaktuWib($date)
    {
        if (!$date) return '-';
        $c = Carbon::parse($date);
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];
        $month = $months[$c->month] ?? $c->format('M');
        return $c->format('d') . ' ' . $month . ' ' . $c->format('Y') . ' • ' . $c->format('H.i') . ' WIB';
    }

    /**
     * Format tanggal lengkap (mis. 21 November 2026 • 09.45 WIB)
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
     * Helper untuk mengambil jumlah notifikasi belum dibaca milik user yang login.
     * Mengambil dari auth()->id() agar dapat dipakai ulang oleh Auditor.
     */
    protected function getUnreadCount($userId)
    {
        return DB::table('notifikasi')
            ->where('id_penerima', $userId)
            ->where('sudah_dibaca', 0)
            ->count();
    }

    /**
     * 1. Daftar Notifikasi (Frame 10, Frame 10.1, Frame 10.3, Frame 10.4)
     */
    public function index(Request $request)
    {
        $userId = Auth::id();
        $user = Auth::user();

        try {
            // Hitung kartu ringkasan untuk notifikasi milik user yang login
            $totalNotifikasi = DB::table('notifikasi')
                ->where('id_penerima', $userId)
                ->count();

            $unreadCount = DB::table('notifikasi')
                ->where('id_penerima', $userId)
                ->where('sudah_dibaca', 0)
                ->count();

            // Kondisi kosong (Frame 10.1) jika total notifikasi 0 dan tidak ada pencarian/filter
            $search = trim($request->query('search', ''));
            $kategoriFilter = trim($request->query('kategori', ''));
            $statusFilter = trim($request->query('status', ''));

            if ($totalNotifikasi === 0 && empty($search) && empty($kategoriFilter) && empty($statusFilter)) {
                return view('admin.notifikasi', [
                    'viewMode' => 'empty',
                    'user' => $user,
                    'unreadNotifications' => 0,
                    'totalNotifikasi' => 0,
                    'unreadCount' => 0,
                ]);
            }

            // Query daftar notifikasi milik user yang login
            $query = DB::table('notifikasi')
                ->leftJoin('pengajuan', 'notifikasi.id_pengajuan', '=', 'pengajuan.id_pengajuan')
                ->leftJoin('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
                ->where('notifikasi.id_penerima', $userId)
                ->select(
                    'notifikasi.*',
                    'pengajuan.nomor_pengajuan',
                    'pelaku_usaha.nama_usaha'
                );

            // Filter Pencarian
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('notifikasi.judul', 'LIKE', '%' . $search . '%')
                      ->orWhere('notifikasi.isi', 'LIKE', '%' . $search . '%')
                      ->orWhere('pengajuan.nomor_pengajuan', 'LIKE', '%' . $search . '%')
                      ->orWhere('pelaku_usaha.nama_usaha', 'LIKE', '%' . $search . '%');
                });
            }

            // Filter Kategori (menggunakan nilai ENUM dari SQL v2)
            $validKategori = [
                'Penugasan Auditor',
                'Perubahan Status Pemeriksaan',
                'Catatan Perbaikan',
                'Dokumen Revisi Diterima'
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
                ->paginate(6)
                ->withQueryString();

            return view('admin.notifikasi', [
                'viewMode' => 'index',
                'user' => $user,
                'unreadNotifications' => $unreadCount,
                'totalNotifikasi' => $totalNotifikasi,
                'unreadCount' => $unreadCount,
                'notifikasiList' => $notifikasiList,
                'filteredCount' => $filteredCount,
                'search' => $search,
                'kategoriFilter' => $kategoriFilter,
                'statusFilter' => $statusFilter,
                'validKategori' => $validKategori,
            ]);
        } catch (\Throwable $e) {
            // Tampilan gagal dimuat (Frame 10.3)
            return view('admin.notifikasi', [
                'viewMode' => 'error',
                'user' => $user,
                'unreadNotifications' => '—',
                'errorMessage' => $e->getMessage(),
            ]);
        }
    }

    /**
     * 2. Detail Notifikasi (Frame 10.2)
     */
    public function show($id)
    {
        $userId = Auth::id();
        $user = Auth::user();

        try {
            // Cari notifikasi berdasarkan ID dan pastikan milik user yang sedang login
            $notifikasi = DB::table('notifikasi')
                ->leftJoin('pengajuan', 'notifikasi.id_pengajuan', '=', 'pengajuan.id_pengajuan')
                ->leftJoin('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
                ->where('notifikasi.id_notifikasi', $id)
                ->where('notifikasi.id_penerima', $userId)
                ->select(
                    'notifikasi.*',
                    'pengajuan.nomor_pengajuan',
                    'pengajuan.jenis_pengajuan',
                    'pelaku_usaha.nama_usaha',
                    DB::raw("(SELECT nama_produk FROM produk WHERE produk.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as nama_produk")
                )
                ->first();

            // Bila id bukan milik user atau tidak ada, tampilkan kondisi "tidak ditemukan"
            if (!$notifikasi) {
                return view('admin.notifikasi', [
                    'viewMode' => 'not_found',
                    'user' => $user,
                    'unreadNotifications' => $this->getUnreadCount($userId),
                ]);
            }

            // Otomatis tandai sudah dibaca jika belum dibaca
            if ($notifikasi->sudah_dibaca == 0) {
                DB::table('notifikasi')
                    ->where('id_notifikasi', $notifikasi->id_notifikasi)
                    ->where('id_penerima', $userId)
                    ->update([
                        'sudah_dibaca' => 1,
                        'waktu_dibaca' => now(),
                    ]);

                $notifikasi->sudah_dibaca = 1;
                $notifikasi->waktu_dibaca = now();
            }

            $unreadCount = $this->getUnreadCount($userId);

            return view('admin.notifikasi', [
                'viewMode' => 'detail',
                'user' => $user,
                'unreadNotifications' => $unreadCount,
                'notifikasi' => $notifikasi,
            ]);
        } catch (\Throwable $e) {
            return view('admin.notifikasi', [
                'viewMode' => 'error',
                'user' => $user,
                'unreadNotifications' => '—',
                'errorMessage' => $e->getMessage(),
            ]);
        }
    }

    /**
     * 3. Tandai Satu Notifikasi Sudah Dibaca (admin.notifikasi.baca)
     */
    public function tandaiDibaca($id)
    {
        $userId = Auth::id();

        try {
            $updated = DB::table('notifikasi')
                ->where('id_notifikasi', $id)
                ->where('id_penerima', $userId)
                ->update([
                    'sudah_dibaca' => 1,
                    'waktu_dibaca' => now(),
                ]);

            if (!$updated) {
                return redirect()->route('admin.notifikasi')->with('error', 'Notifikasi tidak ditemukan atau bukan milik Anda.');
            }

            return redirect()->back()->with('success', 'Notifikasi berhasil ditandai sudah dibaca.');
        } catch (\Throwable $e) {
            return view('admin.notifikasi', [
                'viewMode' => 'error',
                'user' => Auth::user(),
                'unreadNotifications' => '—',
                'errorMessage' => 'Terjadi kendala saat memperbarui status notifikasi: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * 4. Tandai Semua Notifikasi Sudah Dibaca (admin.notifikasi.baca-semua)
     */
    public function tandaiSemuaDibaca()
    {
        $userId = Auth::id();

        try {
            DB::table('notifikasi')
                ->where('id_penerima', $userId)
                ->where('sudah_dibaca', 0)
                ->update([
                    'sudah_dibaca' => 1,
                    'waktu_dibaca' => now(),
                ]);

            return redirect()->route('admin.notifikasi')->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
        } catch (\Throwable $e) {
            return view('admin.notifikasi', [
                'viewMode' => 'error',
                'user' => Auth::user(),
                'unreadNotifications' => '—',
                'errorMessage' => 'Terjadi kendala saat memperbarui notifikasi: ' . $e->getMessage(),
            ]);
        }
    }
}
