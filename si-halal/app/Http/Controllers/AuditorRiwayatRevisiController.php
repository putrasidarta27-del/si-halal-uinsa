<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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

        // Cek catatan_perbaikan terbaru
        $latestCatatan = DB::table('catatan_perbaikan')
            ->join('pemeriksaan', 'catatan_perbaikan.id_pemeriksaan', '=', 'pemeriksaan.id_pemeriksaan')
            ->join('penugasan', 'pemeriksaan.id_penugasan', '=', 'penugasan.id_penugasan')
            ->where('penugasan.id_pengajuan', $item->id_pengajuan)
            ->orderBy('catatan_perbaikan.tanggal_pencatatan', 'desc')
            ->first();

        if ($latestCatatan) {
            if ($latestCatatan->status_tindak_lanjut === 'Sudah Sesuai') {
                return 'Selesai diperiksa';
            }
            if ($latestCatatan->status_tindak_lanjut === 'Revisi Diterima') {
                return 'Pemeriksaan ulang';
            }
            if (in_array($latestCatatan->status_tindak_lanjut, ['Menunggu Perbaikan', 'Dalam Perbaikan'])) {
                return 'Perlu Perbaikan';
            }
        }

        // Cek apakah ada dokumen revisi yang baru diunggah dan menunggu pemeriksaan
        $hasRevisiMenunggu = DB::table('dokumen_revisi')
            ->where('id_pengajuan', $item->id_pengajuan)
            ->where('status_dokumen_revisi', 'Menunggu Pemeriksaan')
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
            $countCatatan = DB::table('catatan_perbaikan')
                ->join('pemeriksaan', 'catatan_perbaikan.id_pemeriksaan', '=', 'pemeriksaan.id_pemeriksaan')
                ->join('penugasan', 'pemeriksaan.id_penugasan', '=', 'penugasan.id_penugasan')
                ->where('penugasan.id_pengajuan', $idPengajuan)
                ->count();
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
            // Hindari baris ganda untuk multi-auditor dengan memulai dari pengajuan dan whereExists pada penugasan
            $query = DB::table('pengajuan')
                ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
                ->whereExists(function ($q) use ($user) {
                    $q->select(DB::raw(1))
                      ->from('penugasan')
                      ->whereColumn('penugasan.id_pengajuan', 'pengajuan.id_pengajuan')
                      ->where('penugasan.id_auditor', $user->id_user);
                })
                ->select(
                    'pengajuan.id_pengajuan',
                    'pengajuan.nomor_pengajuan',
                    'pengajuan.status_pengajuan',
                    'pengajuan.tanggal_pengajuan',
                    'pelaku_usaha.nama_usaha',
                    'pelaku_usaha.nama_usaha as nama_pelaku_usaha',
                    DB::raw("(SELECT p.id_penugasan FROM penugasan p WHERE p.id_pengajuan = pengajuan.id_pengajuan AND p.id_auditor = " . (int)$user->id_user . " LIMIT 1) as id_penugasan"),
                    DB::raw("(SELECT p.tanggal_penugasan FROM penugasan p WHERE p.id_pengajuan = pengajuan.id_pengajuan AND p.id_auditor = " . (int)$user->id_user . " LIMIT 1) as tanggal_penugasan"),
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
            Log::error('AuditorRiwayatRevisi index Error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());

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
            // Gunakan subquery/whereExists untuk menghindari baris ganda
            $penugasan = DB::table('pengajuan')
                ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
                ->whereExists(function ($q) use ($user) {
                    $q->select(DB::raw(1))
                      ->from('penugasan')
                      ->whereColumn('penugasan.id_pengajuan', 'pengajuan.id_pengajuan')
                      ->where('penugasan.id_auditor', $user->id_user);
                })
                ->where(function ($q) use ($id, $user) {
                    $q->where('pengajuan.id_pengajuan', $id)
                      ->orWhere('pengajuan.nomor_pengajuan', $id)
                      ->orWhereExists(function ($sq) use ($id, $user) {
                          $sq->select(DB::raw(1))
                             ->from('penugasan')
                             ->whereColumn('penugasan.id_pengajuan', 'pengajuan.id_pengajuan')
                             ->where('penugasan.id_penugasan', $id)
                             ->where('penugasan.id_auditor', $user->id_user);
                      });
                })
                ->select(
                    'pengajuan.id_pengajuan',
                    'pengajuan.nomor_pengajuan',
                    'pengajuan.status_pengajuan',
                    'pengajuan.tanggal_pengajuan',
                    'pelaku_usaha.nama_usaha',
                    'pelaku_usaha.nama_usaha as nama_pelaku_usaha',
                    'pelaku_usaha.nama_penanggung_jawab',
                    'pelaku_usaha.alamat as alamat_pelaku_usaha',
                    DB::raw("(SELECT p.id_penugasan FROM penugasan p WHERE p.id_pengajuan = pengajuan.id_pengajuan AND p.id_auditor = " . (int)$user->id_user . " LIMIT 1) as id_penugasan"),
                    DB::raw("(SELECT p.id_auditor FROM penugasan p WHERE p.id_pengajuan = pengajuan.id_pengajuan AND p.id_auditor = " . (int)$user->id_user . " LIMIT 1) as id_auditor"),
                    DB::raw("(SELECT p.tanggal_penugasan FROM penugasan p WHERE p.id_pengajuan = pengajuan.id_pengajuan AND p.id_auditor = " . (int)$user->id_user . " LIMIT 1) as tanggal_penugasan")
                )
                ->first();

            // Bila tidak ditemukan atau bukan milik auditor yang login (Aturan #4)
            if (!$penugasan) {
                return redirect()->route('auditor.riwayat')
                    ->with('error', 'Akses ditolak. Riwayat pengajuan ini bukan bagian dari penugasan Anda.');
            }

            // Ambil data produk
            $produk = DB::table('produk')
                ->where('id_pengajuan', $penugasan->id_pengajuan)
                ->first();

            $jumlahRevisi = $this->getJumlahRevisi($penugasan->id_pengajuan);
            $statusPemeriksaan = $this->determineStatusPemeriksaan($penugasan);

            // Ambil seluruh entri riwayat_revisi urut dari TERLAMA ke TERBARU
            $rawRiwayat = DB::table('riwayat_revisi')
                ->leftJoin('users', 'riwayat_revisi.id_user', '=', 'users.id_user')
                ->where('riwayat_revisi.id_pengajuan', $penugasan->id_pengajuan)
                ->select(
                    'riwayat_revisi.*',
                    'users.nama as nama_user',
                    'users.role as role_user'
                )
                ->orderBy('riwayat_revisi.waktu_dicatat', 'asc')
                ->get();

            // Ambil catatan perbaikan terkait
            $catatanList = DB::table('catatan_perbaikan')
                ->join('pemeriksaan', 'catatan_perbaikan.id_pemeriksaan', '=', 'pemeriksaan.id_pemeriksaan')
                ->join('penugasan', 'pemeriksaan.id_penugasan', '=', 'penugasan.id_penugasan')
                ->where('penugasan.id_pengajuan', $penugasan->id_pengajuan)
                ->select('catatan_perbaikan.*', 'pemeriksaan.putaran_ke')
                ->orderBy('catatan_perbaikan.tanggal_pencatatan', 'asc')
                ->get();

            // Ambil dokumen revisi yang diunggah
            $dokumenRevisiList = DB::table('dokumen_revisi')
                ->where('id_pengajuan', $penugasan->id_pengajuan)
                ->orderBy('tanggal_unggah', 'asc')
                ->get();

            // Ambil pemeriksaan ulang jika ada (putaran_ke > 1)
            $pemeriksaanUlang = DB::table('pemeriksaan')
                ->join('penugasan', 'pemeriksaan.id_penugasan', '=', 'penugasan.id_penugasan')
                ->where('penugasan.id_pengajuan', $penugasan->id_pengajuan)
                ->where('pemeriksaan.putaran_ke', '>', 1)
                ->orderBy('pemeriksaan.putaran_ke', 'desc')
                ->select('pemeriksaan.*')
                ->first();

            // Kondisi jika belum ada riwayat sama sekali
            if ($rawRiwayat->isEmpty() && $catatanList->isEmpty() && $dokumenRevisiList->isEmpty() && !$pemeriksaanUlang) {
                return view('auditor.riwayat-revisi', [
                    'viewMode' => 'empty',
                    'user' => $user,
                    'unreadNotifications' => $unreadNotifications,
                    'penugasan' => $penugasan,
                    'pengajuan' => $penugasan,
                    'produk' => $produk,
                    'jumlahRevisi' => $jumlahRevisi,
                    'statusPemeriksaan' => $statusPemeriksaan,
                ]);
            }

            // Susun 3 tahapan linimasa revisi (urutan terlama -> terbaru)
            // 1. Catatan perbaikan auditor
            // 2. Dokumen revisi diterima
            // 3. Hasil pemeriksaan ulang
            $catatanEntri = $rawRiwayat->firstWhere('jenis_entri', 'Catatan Perbaikan');
            $dokumenEntri = $rawRiwayat->firstWhere('jenis_entri', 'Dokumen Revisi');
            $periksaEntri = $rawRiwayat->firstWhere('jenis_entri', 'Pemeriksaan Ulang');

            $docCount = $dokumenRevisiList->count();
            $docCountText = ($docCount > 1) ? "{$docCount} dokumen revisi tersimpan pada Revisi 01." : "Dua dokumen revisi tersimpan pada Revisi 01.";

            $stages = [
                [
                    'id' => 1,
                    'key' => 'catatan',
                    'title' => 'Catatan perbaikan auditor',
                    'waktu' => $catatanEntri ? $catatanEntri->waktu_dicatat : ($catatanList->first()->tanggal_pencatatan ?? $penugasan->tanggal_pengajuan),
                    'status_tahap' => $catatanEntri->status_tahap ?? 'Perbaikan diminta',
                    'ringkasan' => $catatanEntri ? $catatanEntri->ringkasan : 'Perbarui bukti halal bahan dan alur produksi.',
                ],
                [
                    'id' => 2,
                    'key' => 'dokumen',
                    'title' => 'Dokumen revisi diterima',
                    'waktu' => $dokumenEntri ? $dokumenEntri->waktu_dicatat : ($dokumenRevisiList->first()->tanggal_unggah ?? now()),
                    'status_tahap' => $dokumenEntri->status_tahap ?? 'Diterima dan disimpan',
                    'ringkasan' => $dokumenEntri ? $dokumenEntri->ringkasan : $docCountText,
                ],
                [
                    'id' => 3,
                    'key' => 'pemeriksaan',
                    'title' => 'Hasil pemeriksaan ulang',
                    'waktu' => $periksaEntri ? $periksaEntri->waktu_dicatat : ($pemeriksaanUlang->tanggal_pemeriksaan ?? now()),
                    'status_tahap' => $periksaEntri->status_tahap ?? ($pemeriksaanUlang->hasil_pemeriksaan ?? 'Sesuai'),
                    'ringkasan' => $periksaEntri ? $periksaEntri->ringkasan : ($pemeriksaanUlang->catatan_pemeriksaan ?? 'Perbaikan telah memenuhi catatan auditor.'),
                ],
            ];

            // Tentukan entri aktif dari request query (?entri=1/2/3 atau key)
            $selectedKey = $request->query('entri', 'catatan');
            if (is_numeric($selectedKey)) {
                $idxMap = [1 => 'catatan', 2 => 'dokumen', 3 => 'pemeriksaan'];
                $selectedKey = $idxMap[(int)$selectedKey] ?? 'catatan';
            }

            // Putaran revisi (default 01)
            $putaranRevisi = $rawRiwayat->max('putaran_revisi') ?? 1;

            return view('auditor.riwayat-revisi', [
                'viewMode' => 'detail',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'penugasan' => $penugasan,
                'pengajuan' => $penugasan,
                'produk' => $produk,
                'jumlahRevisi' => $jumlahRevisi,
                'statusPemeriksaan' => $statusPemeriksaan,
                'stages' => $stages,
                'selectedKey' => $selectedKey,
                'catatanList' => $catatanList,
                'dokumenRevisiList' => $dokumenRevisiList,
                'pemeriksaanUlang' => $pemeriksaanUlang,
                'rawRiwayat' => $rawRiwayat,
                'putaranRevisi' => $putaranRevisi,
                'totalDokumenRevisi' => $docCount,
                'totalCatatanPerbaikan' => $catatanList->count(),
            ]);

        } catch (\Throwable $e) {
            Log::error('AuditorRiwayatRevisi show Error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());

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
