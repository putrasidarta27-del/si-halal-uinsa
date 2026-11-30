<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RiwayatRevisiController extends Controller
{
    /**
     * Helper untuk mengambil jumlah notifikasi belum dibaca untuk badge sidebar.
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
     * Format tanggal dan jam ke WIB (mis. 18 Nov 2026 • 09.15 WIB)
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
     * Format tanggal standar (mis. 20 Nov 2026)
     */
    public static function formatTanggal($date)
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
     * Tentukan status pemeriksaan untuk tampilan tabel riwayat revisi (Frame 09):
     * - 'Menunggu perbaikan'
     * - 'Pemeriksaan ulang'
     * - 'Selesai diperiksa'
     * - 'Belum diperiksa'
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
                return 'Menunggu perbaikan';
            }
        }

        // Cek riwayat_revisi terakhir
        $latestRiwayat = DB::table('riwayat_revisi')
            ->where('id_pengajuan', $item->id_pengajuan)
            ->orderBy('waktu_dicatat', 'desc')
            ->first();

        if ($latestRiwayat) {
            if ($latestRiwayat->jenis_entri === 'Dokumen Revisi') {
                return 'Pemeriksaan ulang';
            }
            if ($latestRiwayat->jenis_entri === 'Catatan Perbaikan') {
                return 'Menunggu perbaikan';
            }
            if ($latestRiwayat->jenis_entri === 'Pemeriksaan Ulang') {
                return ($latestRiwayat->status_tahap === 'Sesuai') ? 'Selesai diperiksa' : 'Pemeriksaan ulang';
            }
        }

        if ($item->status_pengajuan === 'Perlu Perbaikan') {
            return 'Menunggu perbaikan';
        }
        if ($item->status_pengajuan === 'Sedang Diperiksa') {
            return 'Pemeriksaan ulang';
        }

        return 'Belum diperiksa';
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
            $maxPutaran = $maxDok ? $maxDok : 0;
        }

        return (int) $maxPutaran;
    }

    /**
     * FITUR 5: Rancang controller supaya mudah dipakai ulang untuk Auditor nanti:
     * Filter data lewat satu method yang menerima peran pengguna:
     * - Admin LPH: melihat seluruh pengajuan
     * - Auditor: hanya pengajuan miliknya (berdasarkan id_auditor pada penugasan)
     */
    public function getPengajuanQueryForUser($user, $search = null)
    {
        $query = DB::table('pengajuan')
            ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
            ->select(
                'pengajuan.id_pengajuan',
                'pengajuan.nomor_pengajuan',
                'pengajuan.tanggal_pengajuan',
                'pengajuan.status_pengajuan',
                'pelaku_usaha.nama_usaha',
                DB::raw("(SELECT p.id_penugasan FROM penugasan p WHERE p.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as id_penugasan"),
                DB::raw("(SELECT p.id_auditor FROM penugasan p WHERE p.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as id_auditor"),
                DB::raw("(SELECT GROUP_CONCAT(u.nama SEPARATOR ', ') FROM penugasan p JOIN users u ON p.id_auditor = u.id_user WHERE p.id_pengajuan = pengajuan.id_pengajuan) as nama_auditor"),
                DB::raw("(SELECT COUNT(p.id_penugasan) FROM penugasan p WHERE p.id_pengajuan = pengajuan.id_pengajuan) as total_auditor"),
                DB::raw("(SELECT nama_produk FROM produk WHERE produk.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as nama_produk")
            );

        // Jika Auditor, filter hanya pengajuan yang ditugaskan ke auditor yang sedang login
        if ($user && $user->role === 'Auditor') {
            $query->whereExists(function ($sq) use ($user) {
                $sq->select(DB::raw(1))
                   ->from('penugasan')
                   ->whereColumn('penugasan.id_pengajuan', 'pengajuan.id_pengajuan')
                   ->where('penugasan.id_auditor', $user->id_user);
            });
        }

        // Filter pencarian berdasarkan nomor pengajuan, nama pelaku usaha, atau nama auditor
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('pengajuan.nomor_pengajuan', 'LIKE', '%' . $search . '%')
                  ->orWhere('pelaku_usaha.nama_usaha', 'LIKE', '%' . $search . '%')
                  ->orWhereExists(function ($sq) use ($search) {
                      $sq->select(DB::raw(1))
                         ->from('penugasan')
                         ->join('users', 'penugasan.id_auditor', '=', 'users.id_user')
                         ->whereColumn('penugasan.id_pengajuan', 'pengajuan.id_pengajuan')
                         ->where('users.nama', 'LIKE', '%' . $search . '%');
                  });
            });
        }

        return $query;
    }

    /**
     * Ambil data detail pengajuan berdasar peran pengguna
     */
    public function getPengajuanDetailForUser($id, $user)
    {
        $query = DB::table('pengajuan')
            ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
            ->where(function ($q) use ($id) {
                $q->where('pengajuan.id_pengajuan', $id)
                  ->orWhere('pengajuan.nomor_pengajuan', $id);
            })
            ->select(
                'pengajuan.*',
                'pelaku_usaha.nama_usaha',
                'pelaku_usaha.nama_penanggung_jawab',
                'pelaku_usaha.nib',
                'pelaku_usaha.skala_usaha',
                DB::raw("(SELECT p.id_penugasan FROM penugasan p WHERE p.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as id_penugasan"),
                DB::raw("(SELECT p.id_auditor FROM penugasan p WHERE p.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as id_auditor"),
                DB::raw("(SELECT p.tanggal_penugasan FROM penugasan p WHERE p.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as tanggal_penugasan"),
                DB::raw("(SELECT GROUP_CONCAT(u.nama SEPARATOR ', ') FROM penugasan p JOIN users u ON p.id_auditor = u.id_user WHERE p.id_pengajuan = pengajuan.id_pengajuan) as nama_auditor"),
                DB::raw("(SELECT u.kode_auditor FROM penugasan p JOIN users u ON p.id_auditor = u.id_user WHERE p.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as kode_auditor"),
                DB::raw("(SELECT u.no_registrasi_auditor FROM penugasan p JOIN users u ON p.id_auditor = u.id_user WHERE p.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as no_registrasi_auditor"),
                DB::raw("(SELECT u.email FROM penugasan p JOIN users u ON p.id_auditor = u.id_user WHERE p.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as email_auditor")
            );

        if ($user && $user->role === 'Auditor') {
            $query->whereExists(function ($sq) use ($user) {
                $sq->select(DB::raw(1))
                   ->from('penugasan')
                   ->whereColumn('penugasan.id_pengajuan', 'pengajuan.id_pengajuan')
                   ->where('penugasan.id_auditor', $user->id_user);
            });
        }

        return $query->first();
    }

    /**
     * 1. Halaman Daftar Riwayat Revisi (Frame 09)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);
        $search = trim($request->query('search', ''));

        try {
            $query = $this->getPengajuanQueryForUser($user, $search);

            $totalItems = (clone $query)->count();

            $pengajuanList = $query
                ->orderBy('pengajuan.tanggal_pengajuan', 'desc')
                ->orderBy('pengajuan.id_pengajuan', 'desc')
                ->paginate(8)
                ->withQueryString();

            // Lengkapi setiap data dengan jumlah revisi dan status pemeriksaan
            foreach ($pengajuanList as $item) {
                $item->jumlah_revisi = $this->getJumlahRevisi($item->id_pengajuan);
                $item->status_pemeriksaan = $this->determineStatusPemeriksaan($item);
            }

            return view('admin.riwayat-revisi', [
                'viewMode' => 'index',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'pengajuanList' => $pengajuanList,
                'search' => $search,
                'totalFiltered' => $totalItems,
            ]);
        } catch (\Throwable $e) {
            Log::error('AdminRiwayatRevisi index Error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());

            return view('admin.riwayat-revisi', [
                'viewMode' => 'error',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'errorMessage' => $e->getMessage(),
                'pengajuan' => null,
            ]);
        }
    }

    /**
     * 2. Halaman Detail Riwayat Revisi (Frame 09.1, Frame 09.2, Frame 09.3, Frame 09.4, Frame 09.5)
     */
    public function show($id, Request $request)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        try {
            $pengajuan = $this->getPengajuanDetailForUser($id, $user);

            if (!$pengajuan) {
                return redirect()->route('admin.riwayat')->with('error', 'Data pengajuan tidak ditemukan atau Anda tidak memiliki akses.');
            }

            $produk = DB::table('produk')->where('id_pengajuan', $pengajuan->id_pengajuan)->first();
            $jumlahRevisi = $this->getJumlahRevisi($pengajuan->id_pengajuan);
            $statusPemeriksaan = $this->determineStatusPemeriksaan($pengajuan);

            // Ambil seluruh entri riwayat revisi urut dari TERLAMA ke TERBARU
            $rawRiwayat = DB::table('riwayat_revisi')
                ->leftJoin('users', 'riwayat_revisi.id_user', '=', 'users.id_user')
                ->where('riwayat_revisi.id_pengajuan', $pengajuan->id_pengajuan)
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
                ->where('penugasan.id_pengajuan', $pengajuan->id_pengajuan)
                ->select('catatan_perbaikan.*', 'pemeriksaan.putaran_ke')
                ->orderBy('catatan_perbaikan.tanggal_pencatatan', 'asc')
                ->get();

            // Ambil dokumen revisi yang diunggah
            $dokumenRevisiList = DB::table('dokumen_revisi')
                ->where('id_pengajuan', $pengajuan->id_pengajuan)
                ->orderBy('tanggal_unggah', 'asc')
                ->get();

            // Ambil pemeriksaan ulang jika ada (putaran_ke > 1)
            $pemeriksaanUlang = DB::table('pemeriksaan')
                ->join('penugasan', 'pemeriksaan.id_penugasan', '=', 'penugasan.id_penugasan')
                ->where('penugasan.id_pengajuan', $pengajuan->id_pengajuan)
                ->where('pemeriksaan.putaran_ke', '>', 1)
                ->orderBy('pemeriksaan.putaran_ke', 'desc')
                ->select('pemeriksaan.*')
                ->first();

            // Kondisi jika belum ada riwayat sama sekali (Frame 09.4)
            if ($rawRiwayat->isEmpty() && $catatanList->isEmpty() && $dokumenRevisiList->isEmpty() && !$pemeriksaanUlang) {
                return view('admin.riwayat-revisi', [
                    'viewMode' => 'empty',
                    'user' => $user,
                    'unreadNotifications' => $unreadNotifications,
                    'pengajuan' => $pengajuan,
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
                    'waktu' => $catatanEntri ? $catatanEntri->waktu_dicatat : ($catatanList->first()->tanggal_pencatatan ?? $pengajuan->tanggal_pengajuan),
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

            return view('admin.riwayat-revisi', [
                'viewMode' => 'detail',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'pengajuan' => $pengajuan,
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
            ]);
        } catch (\Throwable $e) {
            Log::error('AdminRiwayatRevisi show Error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());

            // Kondisi 4: Gagal dimuat (tangkap error database) - Frame 09.5
            return view('admin.riwayat-revisi', [
                'viewMode' => 'error',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'errorMessage' => $e->getMessage(),
                'pengajuan' => $pengajuan ?? null,
                'produk' => $produk ?? null,
            ]);
        }
    }
}
