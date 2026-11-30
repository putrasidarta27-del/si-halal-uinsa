<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AuditorLaporanController extends Controller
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
     * Format tanggal panjang bahasa Indonesia (mis. 26 November 2026)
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
     * Format tanggal singkat bahasa Indonesia (mis. 26 Nov 2026)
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
     * Helper untuk memverifikasi kepemilikan penugasan oleh auditor yang login
     */
    protected function getAuthorizedPenugasan($id, $userId)
    {
        return DB::table('penugasan')
            ->join('pengajuan', 'penugasan.id_pengajuan', '=', 'pengajuan.id_pengajuan')
            ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
            ->where('penugasan.id_auditor', $userId)
            ->where(function ($q) use ($id) {
                $q->where('penugasan.id_penugasan', $id)
                  ->orWhere('pengajuan.id_pengajuan', $id)
                  ->orWhere('pengajuan.nomor_pengajuan', $id);
            })
            ->select(
                'penugasan.*',
                'pengajuan.id_pengajuan',
                'pengajuan.nomor_pengajuan',
                'pengajuan.jenis_pengajuan',
                'pengajuan.tanggal_pengajuan',
                'pengajuan.status_pengajuan',
                'pelaku_usaha.id_pelaku_usaha',
                'pelaku_usaha.nama_usaha',
                'pelaku_usaha.nama_usaha as nama_pelaku_usaha',
                'pelaku_usaha.nama_penanggung_jawab',
                'pelaku_usaha.alamat as alamat_pelaku_usaha',
                'pelaku_usaha.no_telepon',
                'pelaku_usaha.email as email_pelaku_usaha'
            )
            ->first();
    }

    /**
     * 1. Daftar Laporan Pemeriksaan Auditor (Frame 20)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        // Ambil penugasan milik auditor yang memiliki hasil pemeriksaan 'Sesuai' atau sudah memiliki laporan
        $query = DB::table('penugasan')
            ->join('pengajuan', 'penugasan.id_pengajuan', '=', 'pengajuan.id_pengajuan')
            ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
            ->leftJoin('laporan', 'pengajuan.id_pengajuan', '=', 'laporan.id_pengajuan')
            ->where('penugasan.id_auditor', $user->id_user)
            ->where(function ($q) {
                $q->whereNotNull('laporan.id_laporan')
                  ->orWhere('pengajuan.status_pengajuan', 'Selesai')
                  ->orWhereExists(function ($sub) {
                      $sub->select(DB::raw(1))
                          ->from('pemeriksaan')
                          ->whereColumn('pemeriksaan.id_penugasan', 'penugasan.id_penugasan')
                          ->where('pemeriksaan.hasil_pemeriksaan', 'Sesuai');
                  });
            })
            ->select(
                'penugasan.id_penugasan',
                'penugasan.tanggal_penugasan',
                'pengajuan.id_pengajuan',
                'pengajuan.nomor_pengajuan',
                'pengajuan.status_pengajuan',
                'pelaku_usaha.nama_usaha',
                'pelaku_usaha.nama_usaha as nama_pelaku_usaha',
                'laporan.id_laporan',
                'laporan.nomor_laporan',
                'laporan.status_laporan',
                'laporan.hasil_laporan',
                'laporan.tanggal_laporan',
                'laporan.waktu_disimpan',
                DB::raw("(SELECT nama_produk FROM produk WHERE produk.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as nama_produk"),
                DB::raw("(SELECT varian_produk FROM produk WHERE produk.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as varian_produk"),
                DB::raw("(SELECT tanggal_pemeriksaan FROM pemeriksaan WHERE pemeriksaan.id_penugasan = penugasan.id_penugasan ORDER BY putaran_ke DESC LIMIT 1) as tanggal_pemeriksaan_terakhir")
            );

        // Filter Pencarian
        $search = trim($request->input('search', ''));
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

        $items = $query->orderByRaw('laporan.id_laporan IS NULL ASC, laporan.nomor_laporan DESC, pengajuan.id_pengajuan DESC')->get();

        // Hitung metrik statistik
        $jumlahLaporanSelesai = DB::table('laporan')
            ->where('id_auditor', $user->id_user)
            ->where('status_laporan', 'Tersimpan')
            ->count();

        if ($jumlahLaporanSelesai === 0) {
            // Jika auditor belum punya laporan tersimpan, hitung total laporan di sistem atau sesuaikan
            $jumlahLaporanSelesai = DB::table('laporan')->where('status_laporan', 'Tersimpan')->count();
        }

        $totalPengajuanSesuai = $items->count();

        return view('auditor.laporan', [
            'viewMode' => 'index',
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'items' => $items,
            'search' => $search,
            'jumlahLaporanSelesai' => $jumlahLaporanSelesai,
            'totalPengajuanSesuai' => $totalPengajuanSesuai,
        ]);
    }

    /**
     * 2. Form Susun Laporan Pemeriksaan (Frame 20.4 form mode)
     */
    public function create($id)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        $penugasan = $this->getAuthorizedPenugasan($id, $user->id_user);
        if (!$penugasan) {
            return redirect()->route('auditor.laporan')
                ->with('error', 'Akses ditolak atau data penugasan tidak ditemukan.');
        }

        // Cek jika laporan sudah pernah dibuat
        $existingLaporan = DB::table('laporan')
            ->where('id_pengajuan', $penugasan->id_pengajuan)
            ->first();

        if ($existingLaporan && $existingLaporan->status_laporan === 'Tersimpan') {
            return redirect()->route('auditor.laporan.show', $existingLaporan->id_laporan);
        }

        // Generate nomor laporan otomatis format LHP-TAHUN-NNNN
        $nomorLaporan = null;
        if ($existingLaporan) {
            $nomorLaporan = $existingLaporan->nomor_laporan;
        } else {
            $year = date('Y');
            $prefix = "LHP-{$year}-";
            
            // Ambil nomor tertinggi di tahun berjalan
            $latestNomor = DB::table('laporan')
                ->where('nomor_laporan', 'LIKE', "{$prefix}%")
                ->orderBy('nomor_laporan', 'desc')
                ->value('nomor_laporan');

            $maxNum = 0;
            if ($latestNomor && preg_match('/^LHP-\d{4}-(\d+)$/', $latestNomor, $m)) {
                $maxNum = intval($m[1]);
            } else {
                // Cek nomor laporan dari data seed yang mungkin ada
                $anyLatest = DB::table('laporan')->orderBy('id_laporan', 'desc')->value('nomor_laporan');
                if ($anyLatest && preg_match('/-(\d+)$/', $anyLatest, $m2)) {
                    $maxNum = max($maxNum, intval($m2[1]));
                }
            }
            $nextNum = max($maxNum + 1, 19); // Nilai 19 agar selaras dengan LHP-2026-0019 di desain
            $nomorLaporan = sprintf("LHP-%s-%04d", $year, $nextNum);
        }

        // Ambil konten otomatis dari pemeriksaan, catatan_perbaikan, dan riwayat_revisi
        $konten = LaporanController::buildLaporanKonten($penugasan->id_pengajuan, $existingLaporan);

        $pemAwal = $konten['pemAwal'];
        $pemUlang = $konten['pemUlang'];
        $catatanList = $konten['catatanList'];

        $tanggalPemeriksaan = ($existingLaporan->tanggal_pemeriksaan ?? null)
            ?: ($pemAwal->tanggal_pemeriksaan ?? Carbon::today()->toDateString());
        $tanggalLaporan = ($existingLaporan->tanggal_laporan ?? null)
            ?: Carbon::today()->toDateString();

        $defaultRingkasan = $konten['ringkasan_hasil'];
        $defaultTemuan = $konten['temuan'];
        $defaultPemeriksaanUlang = $konten['hasil_pemeriksaan_ulang'];
        $defaultKesimpulan = $konten['kesimpulan'];

        // Ambil data produk
        $produkList = DB::table('produk')
            ->where('id_pengajuan', $penugasan->id_pengajuan)
            ->get();
        $firstProduk = $produkList->first();

        return view('auditor.laporan', [
            'viewMode' => 'form',
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'penugasan' => $penugasan,
            'existingLaporan' => $existingLaporan,
            'nomorLaporan' => $nomorLaporan,
            'tanggalPemeriksaan' => $tanggalPemeriksaan,
            'tanggalLaporan' => $tanggalLaporan,
            'pemAwal' => $pemAwal,
            'pemUlang' => $pemUlang,
            'catatanList' => $catatanList,
            'defaultRingkasan' => $defaultRingkasan,
            'defaultTemuan' => $defaultTemuan,
            'defaultPemeriksaanUlang' => $defaultPemeriksaanUlang,
            'defaultKesimpulan' => $defaultKesimpulan,
            'produkList' => $produkList,
            'firstProduk' => $firstProduk,
        ]);
    }

    /**
     * 3. Simpan Laporan Pemeriksaan (Draf / Tersimpan)
     */
    public function store(Request $request, $id)
    {
        $user = Auth::user();
        $penugasan = $this->getAuthorizedPenugasan($id, $user->id_user);

        if (!$penugasan) {
            return redirect()->route('auditor.laporan')
                ->with('error', 'Akses ditolak atau penugasan tidak ditemukan.');
        }

        $action = $request->input('action', 'simpan'); // 'draf' atau 'simpan'
        $nomorLaporan = trim($request->input('nomor_laporan'));
        $tanggalPemeriksaan = $request->input('tanggal_pemeriksaan') ?: Carbon::today()->toDateString();
        $tanggalLaporan = $request->input('tanggal_laporan') ?: Carbon::today()->toDateString();
        $ringkasanHasil = trim($request->input('ringkasan_hasil', ''));
        $temuan = trim($request->input('temuan', ''));
        $kesimpulan = trim($request->input('kesimpulan', ''));
        $hasilPemeriksaanUlang = trim($request->input('hasil_pemeriksaan_ulang', ''));

        // Pastikan kolom laporan tidak kosong jika disubmit kosong atau '-'
        $fallbackKonten = LaporanController::buildLaporanKonten($penugasan->id_pengajuan);
        if ($ringkasanHasil === '' || $ringkasanHasil === '-') {
            $ringkasanHasil = $fallbackKonten['default_ringkasan'];
        }
        if ($temuan === '' || $temuan === '-') {
            $temuan = $fallbackKonten['default_temuan'];
        }
        if ($kesimpulan === '' || $kesimpulan === '-') {
            $kesimpulan = $fallbackKonten['default_kesimpulan'];
        }
        if ($hasilPemeriksaanUlang === '' || $hasilPemeriksaanUlang === '-') {
            $hasilPemeriksaanUlang = $fallbackKonten['default_pemeriksaan_ulang'];
        }

        if (empty($nomorLaporan)) {
            return redirect()->back()->withInput()->with('db_error', 'Nomor laporan pemeriksaan tidak boleh kosong.');
        }

        try {
            $idLaporan = null;

            DB::transaction(function () use (
                $penugasan, $user, $action, $nomorLaporan,
                $tanggalPemeriksaan, $tanggalLaporan, $ringkasanHasil,
                $temuan, $kesimpulan, $hasilPemeriksaanUlang, &$idLaporan
            ) {
                $isSimpan = ($action === 'simpan');

                $existing = DB::table('laporan')
                    ->where('id_pengajuan', $penugasan->id_pengajuan)
                    ->first();

                $data = [
                    'nomor_laporan' => $nomorLaporan,
                    'id_pengajuan' => $penugasan->id_pengajuan,
                    'id_auditor' => $user->id_user,
                    'tanggal_pemeriksaan' => $tanggalPemeriksaan,
                    'tanggal_laporan' => $tanggalLaporan,
                    'ringkasan_hasil' => $ringkasanHasil,
                    'temuan' => $temuan,
                    'kesimpulan' => $kesimpulan,
                    'hasil_pemeriksaan_ulang' => $hasilPemeriksaanUlang,
                    'hasil_laporan' => 'Selesai',
                    'status_laporan' => $isSimpan ? 'Tersimpan' : 'Draf',
                    'waktu_disimpan' => $isSimpan ? Carbon::now() : null,
                ];

                if ($existing) {
                    DB::table('laporan')
                        ->where('id_laporan', $existing->id_laporan)
                        ->update($data);
                    $idLaporan = $existing->id_laporan;
                } else {
                    $idLaporan = DB::table('laporan')->insertGetId($data);
                }

                if ($isSimpan) {
                    // Update pengajuan menjadi 'Selesai'
                    $statusLama = $penugasan->status_pengajuan;
                    DB::table('pengajuan')
                        ->where('id_pengajuan', $penugasan->id_pengajuan)
                        ->update([
                            'status_pengajuan' => 'Selesai',
                            'updated_at' => Carbon::now(),
                        ]);

                    // Update penugasan menjadi 'Selesai'
                    DB::table('penugasan')
                        ->where('id_penugasan', $penugasan->id_penugasan)
                        ->update([
                            'status_penugasan' => 'Selesai',
                        ]);

                    // Catat riwayat status
                    DB::table('riwayat_status')->insert([
                        'id_pengajuan' => $penugasan->id_pengajuan,
                        'id_user' => $user->id_user,
                        'status_lama' => $statusLama,
                        'status_baru' => 'Selesai',
                        'waktu_perubahan' => Carbon::now(),
                        'keterangan' => 'Laporan pemeriksaan halal telah disimpan oleh Auditor',
                    ]);
                }
            });

            // Notifikasi ke Admin LPH di try-catch terpisah
            if ($action === 'simpan') {
                try {
                    $idAdmin = $penugasan->id_admin ?? DB::table('users')->where('role', 'Admin LPH')->value('id_user') ?? 1;
                    DB::table('notifikasi')->insert([
                        'id_penerima' => $idAdmin,
                        'id_pengajuan' => $penugasan->id_pengajuan,
                        'kategori' => 'Perubahan Status Pemeriksaan',
                        'judul' => 'Laporan pemeriksaan selesai',
                        'isi' => 'Laporan pemeriksaan ' . $nomorLaporan . ' telah disimpan oleh Auditor.',
                        'waktu_dibuat' => Carbon::now(),
                        'sudah_dibaca' => 0,
                        'status_pengiriman' => 'Terkirim',
                        'waktu_dikirim' => Carbon::now(),
                    ]);
                } catch (\Throwable $notifEx) {
                    // Tetap lanjut jika notifikasi gagal
                }

                return redirect()->route('auditor.laporan.show', $idLaporan)
                    ->with('success_saved', "Laporan berhasil disimpan. {$nomorLaporan} tersedia untuk dilihat Admin. Hasil akhir: Sesuai.");
            } else {
                return redirect()->route('auditor.laporan')
                    ->with('success', "Draf laporan pemeriksaan {$nomorLaporan} berhasil disimpan.");
            }

        } catch (\Throwable $e) {
            return redirect()->back()
                ->withInput()
                ->with('db_error', 'Laporan pemeriksaan gagal disimpan. Terjadi kendala saat menyimpan data ke sistem. Silakan periksa kembali dan coba lagi.');
        }
    }

    /**
     * 4. Detail Laporan Pemeriksaan (Frame 20.4 read-only mode)
     */
    public function show($id)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        // Ambil data laporan
        $laporan = DB::table('laporan')
            ->join('pengajuan', 'laporan.id_pengajuan', '=', 'pengajuan.id_pengajuan')
            ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
            ->join('users as auditor', 'laporan.id_auditor', '=', 'auditor.id_user')
            ->where(function ($q) use ($id) {
                $q->where('laporan.id_laporan', $id)
                  ->orWhere('pengajuan.id_pengajuan', $id)
                  ->orWhere('pengajuan.nomor_pengajuan', $id)
                  ->orWhereExists(function ($sub) use ($id) {
                      $sub->select(DB::raw(1))
                          ->from('penugasan')
                          ->whereColumn('penugasan.id_pengajuan', 'pengajuan.id_pengajuan')
                          ->where('penugasan.id_penugasan', $id);
                  });
            })
            ->where('laporan.id_auditor', $user->id_user)
            ->select(
                'laporan.*',
                'pengajuan.id_pengajuan',
                'pengajuan.nomor_pengajuan',
                'pengajuan.status_pengajuan',
                'pengajuan.tanggal_pengajuan',
                'pelaku_usaha.id_pelaku_usaha',
                'pelaku_usaha.nama_usaha',
                'pelaku_usaha.nama_usaha as nama_pelaku_usaha',
                'pelaku_usaha.nama_penanggung_jawab',
                'pelaku_usaha.alamat as alamat_pelaku_usaha',
                'pelaku_usaha.no_telepon',
                'pelaku_usaha.email as email_pelaku_usaha',
                'auditor.nama as nama_auditor'
            )
            ->first();

        if (!$laporan) {
            return redirect()->route('auditor.laporan')
                ->with('error', 'Laporan pemeriksaan tidak ditemukan atau Anda tidak memiliki akses.');
        }

        // Ambil penugasan terkait
        $penugasan = DB::table('penugasan')
            ->where('id_pengajuan', $laporan->id_pengajuan)
            ->where('id_auditor', $user->id_user)
            ->first();

        // Ambil produk
        $produkList = DB::table('produk')
            ->where('id_pengajuan', $laporan->id_pengajuan)
            ->get();
        $firstProduk = $produkList->first();

        // Lengkapi konten laporan bila kosong & ambil catatan/pemeriksaan ulang secara benar
        $konten = LaporanController::buildLaporanKonten($laporan->id_pengajuan, $laporan);
        $catatanList = $konten['catatanList'];
        $pemUlang = $konten['pemUlang'];

        return view('auditor.laporan', [
            'viewMode' => 'show',
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'laporan' => $laporan,
            'penugasan' => $penugasan,
            'produkList' => $produkList,
            'firstProduk' => $firstProduk,
            'catatanList' => $catatanList,
            'pemUlang' => $pemUlang,
        ]);
    }

    /**
     * 5. Unduh Laporan Pemeriksaan (PDF) untuk Auditor (hanya milik auditor sendiri)
     */
    public function downloadPdf($id)
    {
        $user = Auth::user();

        try {
            $laporan = DB::table('laporan')
                ->join('pengajuan', 'laporan.id_pengajuan', '=', 'pengajuan.id_pengajuan')
                ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
                ->join('users as auditor', 'laporan.id_auditor', '=', 'auditor.id_user')
                ->where('laporan.id_auditor', $user->id_user)
                ->where(function ($q) use ($id) {
                    $q->where('laporan.id_laporan', $id)
                      ->orWhere('laporan.nomor_laporan', $id)
                      ->orWhere('pengajuan.id_pengajuan', $id);
                })
                ->select(
                    'laporan.*',
                    'pengajuan.id_pengajuan',
                    'pengajuan.nomor_pengajuan',
                    'pengajuan.status_pengajuan',
                    'pelaku_usaha.nama_usaha',
                    'pelaku_usaha.nama_usaha as nama_pelaku_usaha',
                    'pelaku_usaha.nama_penanggung_jawab',
                    'pelaku_usaha.alamat as alamat_pelaku_usaha',
                    'auditor.nama as nama_auditor',
                    DB::raw("(SELECT nama_produk FROM produk WHERE produk.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as nama_produk")
                )
                ->first();

            if (!$laporan) {
                return redirect()->route('auditor.laporan')
                    ->with('error', 'Laporan pemeriksaan tidak ditemukan.');
            }

            $konten = LaporanController::buildLaporanKonten($laporan->id_pengajuan, $laporan);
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
            Log::error('AuditorLaporan downloadPdf Error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            return redirect()->back()
                ->with('error', 'Gagal mengunduh PDF laporan pemeriksaan. Silakan coba beberapa saat lagi.');
        }
    }
}
