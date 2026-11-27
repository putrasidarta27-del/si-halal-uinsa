<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuditorRiwayatRevisiController extends Controller
{
    /**
     * Helper untuk mengambil jumlah notifikasi belum dibaca untuk badge sidebar Auditor.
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
     * Format tanggal dan jam ke WIB bahasa Indonesia (mis. 25 November 2026 • 10.15 WIB)
     */
    public static function formatWaktuWib($date)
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
     * Format tanggal panjang (mis. 21 November 2026)
     */
    public static function formatTanggalPanjang($date)
    {
        if (!$date) return '-';
        $c = Carbon::parse($date);
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $month = $months[$c->month] ?? $c->format('F');
        return $c->format('d') . ' ' . $month . ' ' . $c->format('Y');
    }

    /**
     * Tentukan status pemeriksaan untuk tampilan tabel riwayat revisi auditor (Frame 21)
     */
    public function determineStatusPemeriksaan($item)
    {
        if ($item->status_pengajuan === 'Selesai') {
            return 'Selesai diperiksa';
        }

        // Cek apakah ada dokumen revisi yang baru diunggah dan menunggu verifikasi
        $hasRevisiMenunggu = DB::table('dokumen_revisi')
            ->where('id_pengajuan', $item->id_pengajuan)
            ->where('status_verifikasi', 'Menunggu')
            ->exists();

        if ($hasRevisiMenunggu) {
            return 'Pemeriksaan ulang';
        }

        // Cek entri riwayat_revisi terakhir
        $latestRiwayat = DB::table('riwayat_revisi')
            ->where('id_pengajuan', $item->id_pengajuan)
            ->orderBy('waktu_dicatat', 'desc')
            ->first();

        if ($latestRiwayat) {
            if ($latestRiwayat->jenis_entri === 'Dokumen Revisi') {
                return 'Pemeriksaan ulang';
            }
            if ($latestRiwayat->jenis_entri === 'Catatan Perbaikan' || $latestRiwayat->jenis_entri === 'Catatan Tambahan') {
                return 'Perlu Perbaikan';
            }
            if ($latestRiwayat->jenis_entri === 'Pemeriksaan Ulang') {
                return ($latestRiwayat->status_tahap === 'Sesuai') ? 'Selesai diperiksa' : 'Perlu Perbaikan';
            }
        }

        if ($item->status_pengajuan === 'Perlu Perbaikan') {
            return 'Perlu Perbaikan';
        }

        if ($item->status_pengajuan === 'Sedang Diperiksa') {
            return 'Sedang Diperiksa';
        }

        return 'Menunggu perbaikan';
    }

    /**
     * Hitung jumlah revisi untuk suatu pengajuan
     */
    public function getJumlahRevisi($idPengajuan)
    {
        $maxPutaran = DB::table('riwayat_revisi')
            ->where('id_pengajuan', $idPengajuan)
            ->max('putaran_revisi');

        if (!$maxPutaran) {
            $maxDok = DB::table('dokumen_revisi')->where('id_pengajuan', $idPengajuan)->max('revisi_ke');
            $maxPutaran = $maxDok ?: 0;
        }

        if (!$maxPutaran) {
            $countCatatan = DB::table('catatan_perbaikan')->where('id_pengajuan', $idPengajuan)->count();
            $maxPutaran = $countCatatan > 0 ? 1 : 0;
        }

        return (int) $maxPutaran;
    }

    /**
     * 1. Daftar Riwayat Revisi Auditor (Frame 21)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);
        $search = trim($request->input('search', ''));

        try {
            // Query HANYA pengajuan yang ditugaskan ke auditor yang login
            $query = DB::table('penugasan')
                ->join('pengajuan', 'penugasan.id_pengajuan', '=', 'pengajuan.id_pengajuan')
                ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
                ->where('penugasan.id_auditor', $user->id_user)
                ->select(
                    'penugasan.id_penugasan',
                    'penugasan.id_auditor',
                    'penugasan.tanggal_penugasan',
                    'pengajuan.id_pengajuan',
                    'pengajuan.nomor_pengajuan',
                    'pengajuan.status_pengajuan',
                    'pengajuan.tanggal_pengajuan',
                    'pelaku_usaha.nama_usaha',
                    'pelaku_usaha.nama_usaha as nama_pelaku_usaha',
                    DB::raw("(SELECT nama_produk FROM produk WHERE produk.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as nama_produk")
                );

            // Filter Pencarian berdasarkan nomor pengajuan atau nama pelaku usaha
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('pengajuan.nomor_pengajuan', 'LIKE', '%' . $search . '%')
                      ->orWhere('pelaku_usaha.nama_usaha', 'LIKE', '%' . $search . '%')
                      ->orWhereExists(function ($sub) use ($search) {
                          $sub->select(DB::raw(1))
                              ->from('produk')
                              ->whereColumn('produk.id_pengajuan', 'pengajuan.id_pengajuan')
                              ->where('produk.nama_produk', 'LIKE', '%' . $search . '%');
                      });
                });
            }

            $pengajuanList = $query
                ->orderBy('pengajuan.tanggal_pengajuan', 'desc')
                ->orderBy('pengajuan.id_pengajuan', 'desc')
                ->get();

            // Lengkapi data dengan jumlah revisi dan status pemeriksaan
            foreach ($pengajuanList as $item) {
                $item->jumlah_revisi = $this->getJumlahRevisi($item->id_pengajuan);
                $item->status_pemeriksaan = $this->determineStatusPemeriksaan($item);
            }

            // Kondisi 21.2: Bila auditor sama sekali belum memiliki penugasan
            if ($pengajuanList->isEmpty() && empty($search)) {
                return view('auditor.riwayat-revisi', [
                    'viewMode' => 'empty',
                    'user' => $user,
                    'unreadNotifications' => $unreadNotifications,
                    'pengajuanList' => $pengajuanList,
                    'search' => $search,
                ]);
            }

            return view('auditor.riwayat-revisi', [
                'viewMode' => 'index',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'pengajuanList' => $pengajuanList,
                'search' => $search,
                'totalItems' => $pengajuanList->count(),
            ]);

        } catch (\Throwable $e) {
            // Kondisi 21.3: Gagal dimuat (try-catch)
            return view('auditor.riwayat-revisi', [
                'viewMode' => 'error',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'errorMessage' => $e->getMessage(),
            ]);
        }
    }

    /**
     * 2. Detail Riwayat Revisi (Frame 21.1)
     */
    public function show($id, Request $request)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        try {
            // Verifikasi Otorisasi: Hanya auditor penugasan terkait yang boleh melihat
            $penugasan = DB::table('penugasan')
                ->join('pengajuan', 'penugasan.id_pengajuan', '=', 'pengajuan.id_pengajuan')
                ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
                ->where(function ($q) use ($id) {
                    $q->where('penugasan.id_pengajuan', $id)
                      ->orWhere('penugasan.id_penugasan', $id)
                      ->orWhere('pengajuan.nomor_pengajuan', $id);
                })
                ->select(
                    'penugasan.id_penugasan',
                    'penugasan.id_auditor',
                    'penugasan.tanggal_penugasan',
                    'pengajuan.id_pengajuan',
                    'pengajuan.nomor_pengajuan',
                    'pengajuan.status_pengajuan',
                    'pengajuan.tanggal_pengajuan',
                    'pelaku_usaha.nama_usaha',
                    'pelaku_usaha.nama_usaha as nama_pelaku_usaha',
                    'pelaku_usaha.nama_penanggung_jawab',
                    'pelaku_usaha.alamat as alamat_pelaku_usaha'
                )
                ->first();

            // Bila tidak ditemukan atau bukan milik auditor yang login (Aturan #4)
            if (!$penugasan || $penugasan->id_auditor != $user->id_user) {
                return redirect()->route('auditor.riwayat')
                    ->with('error', 'Akses ditolak. Riwayat pengajuan ini bukan bagian dari penugasan Anda.');
            }

            // Ambil data produk
            $produk = DB::table('produk')
                ->where('id_pengajuan', $penugasan->id_pengajuan)
                ->first();

            // Ambil seluruh entri riwayat_revisi urut terbaru (waktu_dicatat desc)
            $riwayatList = DB::table('riwayat_revisi')
                ->leftJoin('users', 'riwayat_revisi.id_user', '=', 'users.id_user')
                ->where('riwayat_revisi.id_pengajuan', $penugasan->id_pengajuan)
                ->select(
                    'riwayat_revisi.*',
                    'users.nama as nama_user',
                    'users.role as role_user'
                )
                ->orderBy('riwayat_revisi.waktu_dicatat', 'desc')
                ->get();

            // Hitung ringkasan
            $totalDokumenRevisi = DB::table('dokumen_revisi')
                ->where('id_pengajuan', $penugasan->id_pengajuan)
                ->count();

            $totalCatatanPerbaikan = DB::table('catatan_perbaikan')
                ->where('id_pengajuan', $penugasan->id_pengajuan)
                ->count();

            // Kondisi 21.2: Belum ada riwayat revisi
            if ($riwayatList->isEmpty()) {
                return view('auditor.riwayat-revisi', [
                    'viewMode' => 'empty',
                    'user' => $user,
                    'unreadNotifications' => $unreadNotifications,
                    'penugasan' => $penugasan,
                    'produk' => $produk,
                ]);
            }

            return view('auditor.riwayat-revisi', [
                'viewMode' => 'detail',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'penugasan' => $penugasan,
                'produk' => $produk,
                'riwayatList' => $riwayatList,
                'totalDokumenRevisi' => $totalDokumenRevisi,
                'totalCatatanPerbaikan' => $totalCatatanPerbaikan,
            ]);

        } catch (\Throwable $e) {
            // Kondisi 21.3: Gagal dimuat (try-catch)
            return view('auditor.riwayat-revisi', [
                'viewMode' => 'error',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'errorMessage' => $e->getMessage(),
            ]);
        }
    }
}
