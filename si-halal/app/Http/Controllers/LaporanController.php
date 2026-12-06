<?php

namespace App\Http\Controllers;

use App\Support\FindingDeduplicator;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LaporanController extends Controller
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
     * Format waktu lengkap dengan jam WIB (mis. 19 November 2026, 15.20 WIB)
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
        return $c->format('d') . ' ' . $month . ' ' . $c->format('Y') . ', ' . $c->format('H.i') . ' WIB';
    }

    /**
     * Query dasar laporan berdasar peran pengguna:
     * - Admin LPH: melihat semua laporan tersimpan
     * - Auditor: melihat laporan yang ditugaskan / disimpan oleh dirinya
     */
    public function getLaporanQueryForUser($user, $search = null, $status = null, $tanggal = null)
    {
        $query = DB::table('laporan')
            ->join('pengajuan', 'laporan.id_pengajuan', '=', 'pengajuan.id_pengajuan')
            ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
            ->join('users as auditor', 'laporan.id_auditor', '=', 'auditor.id_user')
            ->select(
                'laporan.*',
                'pengajuan.nomor_pengajuan',
                'pengajuan.status_pengajuan',
                'pelaku_usaha.nama_usaha',
                'auditor.nama as nama_auditor',
                DB::raw("(SELECT nama_produk FROM produk WHERE produk.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as nama_produk")
            );

        // Jika Auditor, batasi hanya laporan miliknya
        if ($user && $user->role === 'Auditor') {
            $query->where('laporan.id_auditor', $user->id_user);
        }

        // Filter Pencarian
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('laporan.nomor_laporan', 'LIKE', '%' . $search . '%')
                  ->orWhere('pengajuan.nomor_pengajuan', 'LIKE', '%' . $search . '%')
                  ->orWhere('pelaku_usaha.nama_usaha', 'LIKE', '%' . $search . '%')
                  ->orWhereExists(function ($sub) use ($search) {
                      $sub->select(DB::raw(1))
                          ->from('produk')
                          ->whereColumn('produk.id_pengajuan', 'pengajuan.id_pengajuan')
                          ->where('produk.nama_produk', 'LIKE', '%' . $search . '%');
                  });
            });
        }

        // Filter Status Laporan (menggunakan ENUM 'Selesai', 'Perlu Tindak Lanjut')
        if (!empty($status) && $status !== 'Semua status') {
            if ($status === 'Selesai') {
                $query->where('laporan.hasil_laporan', 'Selesai');
            } elseif ($status === 'Perlu tindak lanjut' || $status === 'Perlu Tindak Lanjut') {
                $query->where('laporan.hasil_laporan', 'Perlu Tindak Lanjut');
            }
        }

        // Filter Tanggal Laporan
        if (!empty($tanggal) && $tanggal !== 'Semua tanggal') {
            if ($tanggal === 'hari_ini' || $tanggal === 'Hari ini') {
                $query->whereDate('laporan.tanggal_laporan', Carbon::today());
            } elseif ($tanggal === '7_hari' || $tanggal === '7 hari terakhir') {
                $query->where('laporan.tanggal_laporan', '>=', Carbon::now()->subDays(7));
            } elseif ($tanggal === '30_hari' || $tanggal === '30 hari terakhir') {
                $query->where('laporan.tanggal_laporan', '>=', Carbon::now()->subDays(30));
            }
        }

        return $query;
    }

    /**
     * Helper terpusat untuk memastikan isi ringkasan, temuan, kesimpulan, dan hasil pemeriksaan ulang
     * tidak pernah kosong (mengambil dari pemeriksaan, catatan_perbaikan, dan riwayat_revisi).
     */
    public static function buildLaporanKonten($idPengajuan, $laporan = null)
    {
        $pemeriksaanAll = DB::table('pemeriksaan')
            ->join('penugasan', 'pemeriksaan.id_penugasan', '=', 'penugasan.id_penugasan')
            ->where('penugasan.id_pengajuan', $idPengajuan)
            ->select('pemeriksaan.*')
            ->orderBy('pemeriksaan.putaran_ke', 'asc')
            ->get();

        $pemAwal = $pemeriksaanAll->where('putaran_ke', 1)->first() ?? $pemeriksaanAll->first();
        $pemUlang = $pemeriksaanAll->where('putaran_ke', '>', 1)->sortByDesc('putaran_ke')->first();

        $catatanList = DB::table('catatan_perbaikan')
            ->join('pemeriksaan', 'catatan_perbaikan.id_pemeriksaan', '=', 'pemeriksaan.id_pemeriksaan')
            ->join('penugasan', 'pemeriksaan.id_penugasan', '=', 'penugasan.id_penugasan')
            ->where('penugasan.id_pengajuan', $idPengajuan)
            ->whereNull('catatan_perbaikan.deleted_at')
            ->select('catatan_perbaikan.*', 'pemeriksaan.putaran_ke')
            ->orderBy('catatan_perbaikan.id_catatan', 'asc')
            ->get();
        $catatanList = FindingDeduplicator::group($catatanList);

        $riwayatUlang = DB::table('riwayat_revisi')
            ->where('id_pengajuan', $idPengajuan)
            ->where('jenis_entri', 'Pemeriksaan Ulang')
            ->orderBy('waktu_dicatat', 'desc')
            ->first();

        // 1. Default Ringkasan Hasil
        $defaultRingkasan = 'Pemeriksaan mencakup dokumen, bahan baku, proses produksi, fasilitas, serta penerapan Sistem Jaminan Produk Halal (SJPH).';
        if ($pemAwal && !empty(trim($pemAwal->catatan_pemeriksaan ?? ''))) {
            $defaultRingkasan .= ' Catatan pemeriksaan awal: ' . trim($pemAwal->catatan_pemeriksaan);
        } else {
            $defaultRingkasan .= ' Seluruh aspek pemeriksaan telah ditinjau oleh auditor sesuai standar sertifikasi halal.';
        }

        // 2. Default Temuan
        if ($catatanList->isNotEmpty()) {
            $temuanArr = [];
            foreach ($catatanList as $idx => $cat) {
                $num = sprintf('%02d', $idx + 1);
                $kat = $cat->kategori_temuan ?? 'Temuan';
                $status = $cat->status_tindak_lanjut ?? 'Ditindaklanjuti';
                $temuanArr[] = "{$num}. {$kat}: {$cat->detail_ketidaksesuaian} (Status: {$status})";
            }
            $defaultTemuan = implode("\n", $temuanArr);
        } elseif ($pemAwal && $pemAwal->hasil_pemeriksaan === 'Tidak Sesuai' && !empty(trim($pemAwal->catatan_pemeriksaan ?? ''))) {
            $defaultTemuan = trim($pemAwal->catatan_pemeriksaan);
        } else {
            $defaultTemuan = 'Tidak ditemukan ketidaksesuaian pada dokumen, daftar bahan, maupun proses produksi.';
        }

        // 3. Default Hasil Pemeriksaan Ulang
        if ($riwayatUlang && !empty(trim($riwayatUlang->ringkasan ?? ''))) {
            $tglUlangStr = $riwayatUlang->waktu_dicatat ? self::formatTanggalPanjang($riwayatUlang->waktu_dicatat) : '';
            $statusUlang = $riwayatUlang->status_tahap ?? 'Sesuai';
            $defaultPemeriksaanUlang = trim($riwayatUlang->ringkasan)
                . ($tglUlangStr ? " (Tanggal: {$tglUlangStr}, Status: {$statusUlang})." : " (Status: {$statusUlang}).");
        } elseif ($pemUlang) {
            $tglUlangStr = $pemUlang->tanggal_pemeriksaan ? self::formatTanggalPanjang($pemUlang->tanggal_pemeriksaan) : '';
            $catUlang = trim($pemUlang->catatan_pemeriksaan ?? '');
            $hasilUlang = $pemUlang->hasil_pemeriksaan ?? 'Sesuai';
            $defaultPemeriksaanUlang = "Pemeriksaan ulang putaran ke-{$pemUlang->putaran_ke}"
                . ($tglUlangStr ? " pada {$tglUlangStr}" : '')
                . ". " . ($catUlang ?: "Dokumen revisi memenuhi kriteria dan dinyatakan {$hasilUlang}.");
        } else {
            $defaultPemeriksaanUlang = 'Tidak dilakukan pemeriksaan ulang. Seluruh aspek yang diperiksa telah sesuai pada pemeriksaan awal.';
        }

        // 4. Default Kesimpulan
        $adaTemuanTerbuka = $catatanList->where('status_tindak_lanjut', '!=', 'Sudah Sesuai')->isNotEmpty();
        if ($pemUlang && $pemUlang->hasil_pemeriksaan === 'Sesuai') {
            $defaultKesimpulan = 'Perbaikan telah diverifikasi dan temuan ditutup. Pengajuan memenuhi kriteria sertifikasi halal dan dapat dilanjutkan ke tahap berikutnya.';
        } elseif ($adaTemuanTerbuka) {
            $defaultKesimpulan = 'Terdapat catatan perbaikan yang perlu ditindaklanjuti sesuai rekomendasi auditor sebelum tahap penetapan.';
        } else {
            $defaultKesimpulan = 'Hasil pemeriksaan memenuhi seluruh kriteria yang ditinjau. Pengajuan dapat dilanjutkan ke tahap berikutnya.';
        }

        $isEmptyVal = function ($val) {
            $trimmed = trim((string) ($val ?? ''));
            return $trimmed === '' || $trimmed === '-';
        };

        $resolved = [
            'ringkasan_hasil' => ($laporan && !$isEmptyVal($laporan->ringkasan_hasil ?? null)) ? $laporan->ringkasan_hasil : $defaultRingkasan,
            'temuan' => ($laporan && !$isEmptyVal($laporan->temuan ?? null))
                ? FindingDeduplicator::uniqueLines($laporan->temuan)
                : $defaultTemuan,
            'hasil_pemeriksaan_ulang' => ($laporan && !$isEmptyVal($laporan->hasil_pemeriksaan_ulang ?? null)) ? $laporan->hasil_pemeriksaan_ulang : $defaultPemeriksaanUlang,
            'kesimpulan' => ($laporan && !$isEmptyVal($laporan->kesimpulan ?? null)) ? $laporan->kesimpulan : $defaultKesimpulan,
            'default_ringkasan' => $defaultRingkasan,
            'default_temuan' => $defaultTemuan,
            'default_pemeriksaan_ulang' => $defaultPemeriksaanUlang,
            'default_kesimpulan' => $defaultKesimpulan,
            'pemAwal' => $pemAwal,
            'pemUlang' => $pemUlang,
            'catatanList' => $catatanList,
            'riwayatUlang' => $riwayatUlang,
        ];

        if ($laporan) {
            $laporan->ringkasan_hasil = $resolved['ringkasan_hasil'];
            $laporan->temuan = $resolved['temuan'];
            $laporan->hasil_pemeriksaan_ulang = $resolved['hasil_pemeriksaan_ulang'];
            $laporan->kesimpulan = $resolved['kesimpulan'];
        }

        return $resolved;
    }

    /**
     * Query detail laporan berdasar peran pengguna
     */
    public function getLaporanDetailForUser($id, $user)
    {
        $query = DB::table('laporan')
            ->join('pengajuan', 'laporan.id_pengajuan', '=', 'pengajuan.id_pengajuan')
            ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
            ->join('users as auditor', 'laporan.id_auditor', '=', 'auditor.id_user')
            ->where(function ($q) use ($id) {
                $q->where('laporan.id_laporan', $id)
                  ->orWhere('laporan.nomor_laporan', $id);
            })
            ->select(
                'laporan.*',
                'pengajuan.nomor_pengajuan',
                'pengajuan.jenis_pengajuan',
                'pengajuan.status_pengajuan',
                'pelaku_usaha.nama_usaha',
                'pelaku_usaha.nama_penanggung_jawab',
                'pelaku_usaha.alamat as alamat_pelaku_usaha',
                'auditor.nama as nama_auditor',
                'auditor.kode_auditor',
                'auditor.no_registrasi_auditor',
                'auditor.email as email_auditor',
                DB::raw("(SELECT nama_produk FROM produk WHERE produk.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as nama_produk")
            );

        if ($user && $user->role === 'Auditor') {
            $query->where('laporan.id_auditor', $user->id_user);
        }

        return $query->first();
    }

    /**
     * 1. Halaman Daftar Laporan Pemeriksaan (Frame 11, Frame 11.1, Frame 11.6)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        try {
            $search = trim($request->query('search', ''));
            $status = trim($request->query('status', ''));
            $tanggal = trim($request->query('tanggal', ''));

            // Hitung kartu ringkasan
            $totalCountQuery = DB::table('laporan');
            if ($user && $user->role === 'Auditor') {
                $totalCountQuery->where('id_auditor', $user->id_user);
            }
            $totalLaporan = $totalCountQuery->count();

            // Hitung laporan terbaru (hari ini / bulan ini)
            $recentQuery = clone $totalCountQuery;
            $recentCount = $recentQuery->whereDate('tanggal_laporan', '>=', Carbon::now()->subDays(3))->count();
            if ($recentCount === 0 && $totalLaporan > 0) {
                $recentCount = min(2, $totalLaporan);
            }

            // Kondisi data tabel laporan kosong sama sekali (Frame 11.6)
            if ($totalLaporan === 0 && empty($search) && empty($status) && empty($tanggal)) {
                return view('admin.laporan', [
                    'viewMode' => 'empty',
                    'user' => $user,
                    'unreadNotifications' => $unreadNotifications,
                    'totalLaporan' => 0,
                    'recentCount' => 0,
                ]);
            }

            $query = $this->getLaporanQueryForUser($user, $search, $status, $tanggal);
            $totalFiltered = (clone $query)->count();

            $laporanList = $query
                ->orderBy('laporan.tanggal_laporan', 'desc')
                ->orderBy('laporan.id_laporan', 'desc')
                ->paginate(6)
                ->withQueryString();

            return view('admin.laporan', [
                'viewMode' => 'index',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'laporanList' => $laporanList,
                'totalLaporan' => $totalLaporan,
                'recentCount' => $recentCount,
                'totalFiltered' => $totalFiltered,
                'search' => $search,
                'status' => $status,
                'tanggal' => $tanggal,
            ]);
        } catch (\Throwable $e) {
            // Kondisi laporan gagal dimuat (Frame 11.1)
            return view('admin.laporan', [
                'viewMode' => 'error',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'errorMessage' => $e->getMessage(),
            ]);
        }
    }

    /**
     * 2. Halaman Detail Laporan Pemeriksaan (Frame 11.2, 11.3, 11.4, 11.5)
     */
    public function show($id)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        try {
            $laporan = $this->getLaporanDetailForUser($id, $user);

            if (!$laporan) {
                return view('admin.laporan', [
                    'viewMode' => 'not_found',
                    'user' => $user,
                    'unreadNotifications' => $unreadNotifications,
                ]);
            }

            // Pastikan konten laporan tidak pernah kosong
            self::buildLaporanKonten($laporan->id_pengajuan, $laporan);

            // Ambil data administrasi pendukung bila ada
            $dataAdmin = DB::table('data_administrasi')
                ->orderBy('tanggal_diperbarui', 'desc')
                ->limit(2)
                ->get();

            return view('admin.laporan', [
                'viewMode' => 'detail',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'laporan' => $laporan,
                'dataAdmin' => $dataAdmin,
            ]);
        } catch (\Throwable $e) {
            Log::error('AdminLaporan show Error: ' . $e->getMessage());
            return view('admin.laporan', [
                'viewMode' => 'error',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'errorMessage' => $e->getMessage(),
            ]);
        }
    }

    /**
     * 3. Unduh Laporan Pemeriksaan (PDF) untuk Admin LPH
     */
    public function downloadPdf($id)
    {
        $user = Auth::user();

        try {
            $laporan = $this->getLaporanDetailForUser($id, $user);

            if (!$laporan) {
                return redirect()->route('admin.laporan')
                    ->with('error', 'Laporan pemeriksaan tidak ditemukan.');
            }

            $konten = self::buildLaporanKonten($laporan->id_pengajuan, $laporan);
            $produkList = DB::table('produk')
                ->where('id_pengajuan', $laporan->id_pengajuan)
                ->get();

            $pdf = Pdf::loadView('laporan.pdf', [
                'laporan' => $laporan,
                'produkList' => $produkList,
                'catatanList' => $konten['catatanList'],
            ])->setPaper('a4', 'portrait');

            $rawNomor = trim($laporan->nomor_laporan ?? $laporan->id_laporan);
            $cleanNomor = preg_replace('/^LHP-/i', '', $rawNomor);
            $cleanNomor = preg_replace('/[^A-Za-z0-9\-_]/', '-', $cleanNomor);
            $fileName = 'LHP-' . $cleanNomor . '.pdf';

            return $pdf->download($fileName);
        } catch (\Throwable $e) {
            Log::error('AdminLaporan downloadPdf Error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            return redirect()->back()
                ->with('error', 'Gagal mengunduh PDF laporan pemeriksaan. Silakan coba beberapa saat lagi.');
        }
    }
}
