<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MonitoringController extends Controller
{
    /**
     * Helper to get unread notification count for sidebar badge.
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
     * 1. Daftar Monitoring Pemeriksaan (Frame 08, Frame 08.2, Frame 08.3)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        try {
            // Hitung kartu ringkasan untuk SEMUA 5 status pengajuan dari tabel pengajuan
            $statusCounts = DB::table('pengajuan')
                ->select('status_pengajuan', DB::raw('count(*) as total'))
                ->groupBy('status_pengajuan')
                ->pluck('total', 'status_pengajuan')
                ->toArray();

            $statMenungguVerifikasi = $statusCounts['Menunggu Verifikasi'] ?? 0;
            $statDitugaskan = $statusCounts['Ditugaskan'] ?? 0;
            $statSedangDiperiksa = $statusCounts['Sedang Diperiksa'] ?? 0;
            $statPerluPerbaikan = $statusCounts['Perlu Perbaikan'] ?? 0;
            $statSelesai = $statusCounts['Selesai'] ?? 0;

            $search = trim($request->query('search', ''));
            $statusFilter = trim($request->query('status_pemeriksaan', ''));

            // Query daftar pengajuan
            $query = DB::table('pengajuan')
                ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
                ->leftJoin('penugasan', 'pengajuan.id_pengajuan', '=', 'penugasan.id_pengajuan')
                ->leftJoin('users as auditor', 'penugasan.id_auditor', '=', 'auditor.id_user')
                ->select(
                    'pengajuan.id_pengajuan',
                    'pengajuan.nomor_pengajuan',
                    'pengajuan.tanggal_pengajuan',
                    'pengajuan.status_pengajuan',
                    'pelaku_usaha.nama_usaha',
                    'penugasan.tanggal_penugasan',
                    'auditor.nama as nama_auditor',
                    DB::raw("(SELECT nama_produk FROM produk WHERE produk.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as nama_produk")
                );

            // Filter pencarian berdasarkan nomor pengajuan atau nama pelaku usaha
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('pengajuan.nomor_pengajuan', 'LIKE', '%' . $search . '%')
                      ->orWhere('pelaku_usaha.nama_usaha', 'LIKE', '%' . $search . '%');
                });
            }

            // Filter status pemeriksaan
            if (!empty($statusFilter) && $statusFilter !== 'Semua status pemeriksaan') {
                $query->where('pengajuan.status_pengajuan', $statusFilter);
            }

            $totalItems = (clone $query)->count();

            $pemeriksaanList = $query
                ->orderBy('pengajuan.tanggal_pengajuan', 'desc')
                ->orderBy('pengajuan.id_pengajuan', 'desc')
                ->paginate(7)
                ->withQueryString();

            return view('admin.monitoring', [
                'viewMode' => 'index',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'pemeriksaanList' => $pemeriksaanList,
                'search' => $search,
                'statusFilter' => $statusFilter,
                'totalFiltered' => $totalItems,
                'statMenungguVerifikasi' => $statMenungguVerifikasi,
                'statDitugaskan' => $statDitugaskan,
                'statSedangDiperiksa' => $statSedangDiperiksa,
                'statPerluPerbaikan' => $statPerluPerbaikan,
                'statSelesai' => $statSelesai,
            ]);
        } catch (\Throwable $e) {
            // Tampilan gagal memuat dashboard (Frame 08.3)
            return view('admin.monitoring', [
                'viewMode' => 'error',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'errorMessage' => $e->getMessage(),
            ]);
        }
    }

    /**
     * 2. Detail Monitoring Pemeriksaan (Frame 08.1)
     */
    public function show($id)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        try {
            // Ambil pengajuan berdasarkan id_pengajuan atau nomor_pengajuan
            $pengajuan = DB::table('pengajuan')
                ->where('id_pengajuan', $id)
                ->orWhere('nomor_pengajuan', $id)
                ->first();

            if (!$pengajuan) {
                return redirect()->route('admin.monitoring')->with('error', 'Data pengajuan tidak ditemukan.');
            }

            $pelaku = DB::table('pelaku_usaha')->where('id_pelaku_usaha', $pengajuan->id_pelaku_usaha)->first();
            $produk = DB::table('produk')->where('id_pengajuan', $pengajuan->id_pengajuan)->first();
            $produkCount = DB::table('produk')->where('id_pengajuan', $pengajuan->id_pengajuan)->count();

            // Ambil penugasan dan data auditor
            $penugasan = DB::table('penugasan')->where('id_pengajuan', $pengajuan->id_pengajuan)->first();
            $auditor = null;
            if ($penugasan && !empty($penugasan->id_auditor)) {
                $auditor = DB::table('users')->where('id_user', $penugasan->id_auditor)->first();
            }

            // Ambil riwayat status untuk timeline dan log
            $riwayatList = DB::table('riwayat_status')
                ->leftJoin('users', 'riwayat_status.id_user', '=', 'users.id_user')
                ->where('riwayat_status.id_pengajuan', $pengajuan->id_pengajuan)
                ->select(
                    'riwayat_status.*',
                    'users.nama as nama_pelaku_aksi',
                    'users.role as role_pelaku_aksi'
                )
                ->orderBy('riwayat_status.waktu_perubahan', 'desc')
                ->get();

            // Ambil catatan perbaikan jika ada
            $catatanList = [];
            if ($penugasan) {
                $catatanList = DB::table('catatan_perbaikan')
                    ->join('pemeriksaan', 'catatan_perbaikan.id_pemeriksaan', '=', 'pemeriksaan.id_pemeriksaan')
                    ->where('pemeriksaan.id_penugasan', $penugasan->id_penugasan)
                    ->select('catatan_perbaikan.*', 'pemeriksaan.putaran_ke')
                    ->orderBy('catatan_perbaikan.tanggal_pencatatan', 'desc')
                    ->get();
            }

            // Hitung perkembangan pemeriksaan (persentase & tahap)
            $status = $pengajuan->status_pengajuan;
            $progressPercent = match($status) {
                'Menunggu Verifikasi' => 20,
                'Ditugaskan' => 40,
                'Sedang Diperiksa' => 50,
                'Perlu Perbaikan' => 60,
                'Selesai' => 100,
                default => 20
            };

            $tahapSelesai = match($status) {
                'Menunggu Verifikasi' => 1,
                'Ditugaskan' => 2,
                'Sedang Diperiksa' => 2,
                'Perlu Perbaikan' => 3,
                'Selesai' => 5,
                default => 1
            };

            // Batas waktu revisi terbaru jika status Perlu Perbaikan
            $latestCatatan = collect($catatanList)->first();
            $batasPengiriman = $latestCatatan ? $latestCatatan->batas_waktu_revisi : null;

            return view('admin.monitoring', [
                'viewMode' => 'detail',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'pengajuan' => $pengajuan,
                'pelaku' => $pelaku,
                'produk' => $produk,
                'produkCount' => $produkCount,
                'penugasan' => $penugasan,
                'auditor' => $auditor,
                'riwayatList' => $riwayatList,
                'catatanList' => $catatanList,
                'latestCatatan' => $latestCatatan,
                'progressPercent' => $progressPercent,
                'tahapSelesai' => $tahapSelesai,
                'batasPengiriman' => $batasPengiriman,
            ]);
        } catch (\Throwable $e) {
            return view('admin.monitoring', [
                'viewMode' => 'error',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'errorMessage' => $e->getMessage(),
            ]);
        }
    }
}
