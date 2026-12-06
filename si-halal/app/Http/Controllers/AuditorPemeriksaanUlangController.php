<?php

namespace App\Http\Controllers;

use App\Support\FindingDeduplicator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

class AuditorPemeriksaanUlangController extends Controller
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
     * Format tanggal Indonesia standar (mis. 21 November 2026)
     */
    public static function formatTanggalIndonesia($date)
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
     * Helper untuk memverifikasi kepemilikan penugasan oleh auditor yang login
     */
    protected function getAuthorizedPenugasan($id, $userId)
    {
        return DB::table('penugasan')
            ->join('pengajuan', 'penugasan.id_pengajuan', '=', 'pengajuan.id_pengajuan')
            ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
            ->where('penugasan.id_auditor', $userId)
            ->where('penugasan.id_penugasan', $id)
            ->select(
                'penugasan.*',
                'pengajuan.id_pengajuan',
                'pengajuan.nomor_pengajuan',
                'pengajuan.status_pengajuan',
                'pengajuan.jenis_pengajuan',
                'pengajuan.tanggal_pengajuan',
                'pelaku_usaha.nama_usaha',
                'pelaku_usaha.nama_penanggung_jawab',
                'pelaku_usaha.nib',
                'pelaku_usaha.skala_usaha'
            )
            ->first();
    }

    protected function getPreviousCatatan($idPenugasan, $putaranKe)
    {
        $previousPutaranKe = max(1, (int) $putaranKe - 1);

        $catatanList = DB::table('catatan_perbaikan')
            ->join('pemeriksaan', 'catatan_perbaikan.id_pemeriksaan', '=', 'pemeriksaan.id_pemeriksaan')
            ->where('pemeriksaan.id_penugasan', $idPenugasan)
            ->where('pemeriksaan.putaran_ke', '<', $putaranKe)
            ->where(function ($query) use ($previousPutaranKe) {
                $query->where('pemeriksaan.putaran_ke', $previousPutaranKe)
                    ->orWhere(function ($olderRounds) use ($previousPutaranKe) {
                        $olderRounds->where('pemeriksaan.putaran_ke', '<', $previousPutaranKe)
                            ->where('catatan_perbaikan.status_tindak_lanjut', '!=', 'Sudah Sesuai');
                    });
            })
            ->whereNull('catatan_perbaikan.deleted_at')
            ->select('catatan_perbaikan.*')
            ->orderBy('id_catatan', 'asc')
            ->get();

        return FindingDeduplicator::group($catatanList);
    }

    protected function validateFindingResults($results, $catatanList, $requireAll, $hasilPemeriksaan = null)
    {
        if (!is_array($results)) {
            return 'Pilih hasil pemeriksaan untuk setiap temuan.';
        }

        $validIds = $catatanList->pluck('id_catatan')->map(function ($idCatatan) {
            return (string) $idCatatan;
        })->all();

        foreach ($results as $idCatatan => $hasilTemuan) {
            if (
                !in_array((string) $idCatatan, $validIds, true)
                || (
                    !in_array($hasilTemuan, ['Sesuai', 'Tidak Sesuai'], true)
                    && !(!$requireAll && $hasilTemuan === '')
                )
            ) {
                return 'Hasil pemeriksaan temuan tidak valid. Muat ulang halaman dan coba lagi.';
            }
        }

        if ($requireAll && count($results) !== count($validIds)) {
            return 'Pilih hasil pemeriksaan untuk seluruh temuan sebelum menyelesaikan pemeriksaan ulang.';
        }

        if ($hasilPemeriksaan === 'Sesuai' && in_array('Tidak Sesuai', $results, true)) {
            return 'Hasil akhir tidak dapat Sesuai selama masih ada temuan yang Belum Sesuai.';
        }

        return null;
    }

    protected function persistFindingResults($results, $catatanList)
    {
        foreach ($results as $idCatatan => $hasilTemuan) {
            if ($hasilTemuan === '') {
                continue;
            }

            $catatan = $catatanList->firstWhere('id_catatan', $idCatatan);
            $relatedCatatanIds = $catatan->related_catatan_ids ?? [$idCatatan];
            $statusCatatan = $hasilTemuan === 'Sesuai' ? 'Sudah Sesuai' : 'Menunggu Perbaikan';
            $statusDokumen = $hasilTemuan === 'Sesuai' ? 'Sudah Diperiksa' : 'Perlu Perbaikan Kembali';

            DB::table('catatan_perbaikan')
                ->whereIn('id_catatan', $relatedCatatanIds)
                ->whereNull('deleted_at')
                ->update(['status_tindak_lanjut' => $statusCatatan]);

            DB::table('dokumen_revisi')
                ->whereIn('id_catatan', $relatedCatatanIds)
                ->update(['status_dokumen_revisi' => $statusDokumen]);
        }
    }

    /**
     * Index: Arahkan ke penugasan aktif auditor yang perlu pemeriksaan ulang
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $penugasan = DB::table('penugasan')
            ->join('pengajuan', 'penugasan.id_pengajuan', '=', 'pengajuan.id_pengajuan')
            ->where('penugasan.id_auditor', $user->id_user)
            ->whereIn('pengajuan.status_pengajuan', ['Perlu Perbaikan', 'Sedang Diperiksa'])
            ->orderBy('penugasan.id_penugasan', 'desc')
            ->first();

        if ($penugasan) {
            return redirect()->route('auditor.ulang.show', $penugasan->id_penugasan);
        }

        return redirect()->route('auditor.penugasan', ['status' => 'Perlu Perbaikan']);
    }

    /**
     * 1. Halaman Pemeriksaan Ulang (Frame 19, 19.1, 19.2, 19.3, 19.4)
     */
    public function show($id)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        // Hanya auditor pemilik penugasan yang boleh mengakses (Aturan #6)
        $penugasan = $this->getAuthorizedPenugasan($id, $user->id_user);

        if (!$penugasan) {
            return redirect()->route('auditor.penugasan')
                ->with('error', 'Penugasan tidak ditemukan atau Anda tidak memiliki akses ke pengajuan ini.');
        }

        // Ambil seluruh produk pengajuan agar konteks pemeriksaan tidak hanya menampilkan produk pertama.
        $produkList = DB::table('produk')
            ->where('id_pengajuan', $penugasan->id_pengajuan)
            ->orderBy('id_produk')
            ->get();

        // Pemeriksaan awal (putaran 1)
        $pemeriksaanAwal = DB::table('pemeriksaan')
            ->where('id_penugasan', $penugasan->id_penugasan)
            ->where('putaran_ke', 1)
            ->first();

        // Cari atau buat pemeriksaan ulang baru (Aturan #2)
        // Saat pertama dibuka, buat baris pemeriksaan baru untuk penugasan yang sama
        // dengan putaran_ke = putaran tertinggi + 1 (status_pemeriksaan 'Draf')
        // dan salin butir checklist_pemeriksaan dengan hasil kosong, dalam satu transaksi,
        // hanya bila belum ada. Perhatikan UNIQUE (id_penugasan, putaran_ke).
        $pemeriksaanUlang = DB::table('pemeriksaan')
            ->where('id_penugasan', $penugasan->id_penugasan)
            ->where('putaran_ke', '>', 1)
            ->orderBy('putaran_ke', 'desc')
            ->first();

        if (!$pemeriksaanUlang) {
            $maxPutaran = DB::table('pemeriksaan')
                ->where('id_penugasan', $penugasan->id_penugasan)
                ->max('putaran_ke') ?? 1;
            $newPutaran = (int)$maxPutaran + 1;

            DB::transaction(function () use ($penugasan, $newPutaran, &$pemeriksaanUlang) {
                // Pengecekan ulang sebelum insert untuk menghindari duplikasi
                $exists = DB::table('pemeriksaan')
                    ->where('id_penugasan', $penugasan->id_penugasan)
                    ->where('putaran_ke', $newPutaran)
                    ->first();

                if (!$exists) {
                    $newId = DB::table('pemeriksaan')->insertGetId([
                        'id_penugasan' => $penugasan->id_penugasan,
                        'putaran_ke' => $newPutaran,
                        'tanggal_pemeriksaan' => Carbon::today(),
                        'catatan_pemeriksaan' => null,
                        'hasil_pemeriksaan' => 'Tidak Sesuai',
                        'status_pemeriksaan' => 'Draf',
                    ]);

                    // Salin butir checklist dari putaran awal atau bawaan dengan hasil kosong (null)
                    $previousChecklist = DB::table('checklist_pemeriksaan')
                        ->join('pemeriksaan', 'checklist_pemeriksaan.id_pemeriksaan', '=', 'pemeriksaan.id_pemeriksaan')
                        ->where('pemeriksaan.id_penugasan', $penugasan->id_penugasan)
                        ->where('pemeriksaan.putaran_ke', 1)
                        ->select('checklist_pemeriksaan.kategori', 'checklist_pemeriksaan.butir_pemeriksaan')
                        ->get();

                    if ($previousChecklist->isEmpty()) {
                        $previousChecklist = collect([
                            (object)['kategori' => 'Dokumen', 'butir_pemeriksaan' => 'Nomor Induk Berusaha (NIB)'],
                            (object)['kategori' => 'Dokumen', 'butir_pemeriksaan' => 'Daftar produk dan bahan'],
                            (object)['kategori' => 'Dokumen', 'butir_pemeriksaan' => 'Diagram alur proses produksi'],
                            (object)['kategori' => 'Dokumen', 'butir_pemeriksaan' => 'Manual Sistem Jaminan Produk Halal'],
                            (object)['kategori' => 'Data Produk dan Bahan', 'butir_pemeriksaan' => 'Nama, merek, dan jenis produk sesuai'],
                            (object)['kategori' => 'Data Produk dan Bahan', 'butir_pemeriksaan' => 'Komposisi dan daftar bahan sesuai'],
                            (object)['kategori' => 'Data Produk dan Bahan', 'butir_pemeriksaan' => 'Produsen serta pemasok bahan sesuai'],
                            (object)['kategori' => 'Data Produk dan Bahan', 'butir_pemeriksaan' => 'Proses produksi sesuai dokumen'],
                        ]);
                    }

                    foreach ($previousChecklist as $item) {
                        DB::table('checklist_pemeriksaan')->insert([
                            'id_pemeriksaan' => $newId,
                            'kategori' => $item->kategori,
                            'butir_pemeriksaan' => $item->butir_pemeriksaan,
                            'hasil' => null,
                            'keterangan' => null,
                        ]);
                    }

                    $pemeriksaanUlang = DB::table('pemeriksaan')->where('id_pemeriksaan', $newId)->first();
                } else {
                    $pemeriksaanUlang = $exists;
                }
            });
        }

        // Checklist untuk pemeriksaan ulang ini
        $checklists = DB::table('checklist_pemeriksaan')
            ->where('id_pemeriksaan', $pemeriksaanUlang->id_pemeriksaan)
            ->get();

        // Tampilkan semua temuan dari putaran terakhir dan temuan lama yang belum selesai.
        $catatanSebelumnya = $this->getPreviousCatatan(
            $penugasan->id_penugasan,
            $pemeriksaanUlang->putaran_ke
        );

        // Dokumen revisi yang diterima untuk pengajuan ini
        $dokumenRevisiList = DB::table('dokumen_revisi')
            ->where('id_pengajuan', $penugasan->id_pengajuan)
            ->orderBy('id_dokumen_revisi', 'asc')
            ->get();

        // Gandengkan catatan perbaikan dengan dokumen revisinya
        foreach ($catatanSebelumnya as $catatan) {
            $relatedCatatanIds = array_map('intval', $catatan->related_catatan_ids ?? [$catatan->id_catatan]);
            $catatan->dokumen = $dokumenRevisiList->filter(function ($dokumen) use ($relatedCatatanIds) {
                return in_array((int) $dokumen->id_catatan, $relatedCatatanIds, true);
            })->values();
        }

        $catatanAktifIds = $catatanSebelumnya->flatMap(function ($catatan) {
            return $catatan->related_catatan_ids ?? [$catatan->id_catatan];
        })->map(function ($idCatatan) {
            return (int) $idCatatan;
        })->unique()->values()->all();
        $dokumenUntukPemeriksaan = $dokumenRevisiList->filter(function ($dokumen) use ($catatanAktifIds) {
            return in_array((int) $dokumen->id_catatan, $catatanAktifIds, true);
        });

        $totalDokumenDiterima = $dokumenUntukPemeriksaan->count();
        $dokumenSesuaiCount = $dokumenUntukPemeriksaan
            ->where('status_dokumen_revisi', 'Sudah Diperiksa')
            ->count();

        // Tanggal revisi terakhir diterima
        $tanggalRevisiDiterima = $dokumenRevisiList->max('tanggal_unggah') ?? Carbon::today();

        return view('auditor.pemeriksaan-ulang', [
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'penugasan' => $penugasan,
            'produkList' => $produkList,
            'pemeriksaanAwal' => $pemeriksaanAwal,
            'pemeriksaanUlang' => $pemeriksaanUlang,
            'checklists' => $checklists,
            'catatanSebelumnya' => $catatanSebelumnya,
            'dokumenRevisiList' => $dokumenRevisiList,
            'totalDokumenDiterima' => $totalDokumenDiterima,
            'dokumenSesuaiCount' => $dokumenSesuaiCount,
            'tanggalRevisiDiterima' => $tanggalRevisiDiterima,
        ]);
    }

    /**
     * 2. Simpan Draf Pemeriksaan Ulang (Aturan #3)
     */
    public function saveDraft(Request $request, $id)
    {
        $user = Auth::user();
        $penugasan = $this->getAuthorizedPenugasan($id, $user->id_user);

        if (!$penugasan) {
            return redirect()->route('auditor.penugasan')
                ->with('error', 'Akses ditolak atau penugasan tidak ditemukan.');
        }

        $pemeriksaanUlang = DB::table('pemeriksaan')
            ->where('id_penugasan', $penugasan->id_penugasan)
            ->where('putaran_ke', '>', 1)
            ->orderBy('putaran_ke', 'desc')
            ->first();

        if (!$pemeriksaanUlang) {
            return redirect()->route('auditor.ulang.show', $penugasan->id_penugasan)
                ->with('error', 'Data pemeriksaan ulang belum ditemukan.');
        }

        $catatanSebelumnya = $this->getPreviousCatatan(
            $penugasan->id_penugasan,
            $pemeriksaanUlang->putaran_ke
        );
        $findingResults = $request->input('hasil_temuan', []);
        $findingValidationError = $this->validateFindingResults(
            $findingResults,
            $catatanSebelumnya,
            false
        );

        if ($findingValidationError) {
            return redirect()->route('auditor.ulang.show', $penugasan->id_penugasan)
                ->withInput()
                ->with('finding_review_error', $findingValidationError);
        }
        $findingResults = array_filter($findingResults, function ($result) {
            return $result !== '';
        });

        try {
            DB::transaction(function () use ($request, $pemeriksaanUlang, $findingResults, $catatanSebelumnya) {
                $hasil = $request->input('hasil_pemeriksaan', 'Tidak Sesuai');
                $catatan = $request->input('catatan_pemeriksaan');

                DB::table('pemeriksaan')
                    ->where('id_pemeriksaan', $pemeriksaanUlang->id_pemeriksaan)
                    ->update([
                        'tanggal_pemeriksaan' => Carbon::today(),
                        'catatan_pemeriksaan' => $catatan,
                        'hasil_pemeriksaan' => $hasil,
                        'status_pemeriksaan' => 'Draf',
                    ]);

                // Simpan checklist bila ada
                $submittedChecklist = $request->input('checklist', []);
                if (!empty($submittedChecklist)) {
                    foreach ($submittedChecklist as $idChecklist => $hasilCheck) {
                        DB::table('checklist_pemeriksaan')
                            ->where('id_checklist', $idChecklist)
                            ->where('id_pemeriksaan', $pemeriksaanUlang->id_pemeriksaan)
                            ->update(['hasil' => $hasilCheck]);
                    }
                }

                $this->persistFindingResults($findingResults, $catatanSebelumnya);
            });

            return redirect()->route('auditor.ulang.show', $penugasan->id_penugasan)
                ->with('success', 'Draf pemeriksaan ulang berhasil disimpan.');
        } catch (\Throwable $e) {
            return redirect()->route('auditor.ulang.show', $penugasan->id_penugasan)
                ->withInput()
                ->with('db_error', 'Gagal menyimpan draf pemeriksaan ulang: ' . $e->getMessage());
        }
    }

    /**
     * 3. Selesaikan Pemeriksaan Ulang (Aturan #3 & #4)
     */
    public function complete(Request $request, $id)
    {
        $user = Auth::user();
        $penugasan = $this->getAuthorizedPenugasan($id, $user->id_user);

        if (!$penugasan) {
            return redirect()->route('auditor.penugasan')
                ->with('error', 'Akses ditolak atau penugasan tidak ditemukan.');
        }

        $pemeriksaanUlang = DB::table('pemeriksaan')
            ->where('id_penugasan', $penugasan->id_penugasan)
            ->where('putaran_ke', '>', 1)
            ->orderBy('putaran_ke', 'desc')
            ->first();

        if (!$pemeriksaanUlang) {
            return redirect()->route('auditor.ulang.show', $penugasan->id_penugasan)
                ->with('error', 'Data pemeriksaan ulang belum ditemukan.');
        }

        $hasil = $request->input('hasil_pemeriksaan', 'Tidak Sesuai');
        $catatanPemeriksaan = trim($request->input('catatan_pemeriksaan', ''));
        $catatanTambahan = trim($request->input('catatan_perbaikan_tambahan', ''));
        $catatanSebelumnya = $this->getPreviousCatatan(
            $penugasan->id_penugasan,
            $pemeriksaanUlang->putaran_ke
        );
        $findingResults = $request->input('hasil_temuan', []);
        $findingValidationError = $this->validateFindingResults(
            $findingResults,
            $catatanSebelumnya,
            $catatanSebelumnya->isNotEmpty(),
            $hasil
        );

        if ($findingValidationError) {
            return redirect()->route('auditor.ulang.show', $penugasan->id_penugasan)
                ->withInput()
                ->with('finding_review_error', $findingValidationError);
        }

        // Validasi: Catatan perbaikan tambahan wajib diisi bila hasil Belum Sesuai (Tidak Sesuai)
        if ($hasil === 'Tidak Sesuai' && empty($catatanTambahan)) {
            return redirect()->route('auditor.ulang.show', $penugasan->id_penugasan)
                ->withInput()
                ->with('catatan_tambahan_error', 'Catatan perbaikan tambahan wajib diisi jika hasil pemeriksaan belum sesuai.');
        }

        try {
            DB::transaction(function () use (
                $penugasan, $pemeriksaanUlang, $user, $hasil,
                $catatanPemeriksaan, $catatanTambahan, $request, $findingResults,
                $catatanSebelumnya
            ) {
                // 1. Simpan pemeriksaan dengan status 'Final'
                DB::table('pemeriksaan')
                    ->where('id_pemeriksaan', $pemeriksaanUlang->id_pemeriksaan)
                    ->update([
                        'tanggal_pemeriksaan' => Carbon::today(),
                        'catatan_pemeriksaan' => $catatanPemeriksaan,
                        'hasil_pemeriksaan' => $hasil,
                        'status_pemeriksaan' => 'Final',
                    ]);

                // 2. Simpan checklist hasil
                $submittedChecklist = $request->input('checklist', []);
                $allChecklist = DB::table('checklist_pemeriksaan')
                    ->where('id_pemeriksaan', $pemeriksaanUlang->id_pemeriksaan)
                    ->get();

                foreach ($allChecklist as $item) {
                    $hasilItem = $submittedChecklist[$item->id_checklist] ?? ($hasil === 'Sesuai' ? 'Sesuai' : 'Tidak Sesuai');
                    DB::table('checklist_pemeriksaan')
                        ->where('id_checklist', $item->id_checklist)
                        ->update(['hasil' => $hasilItem]);
                }

                $this->persistFindingResults($findingResults, $catatanSebelumnya);

                // 3. Insert riwayat_revisi dengan jenis_entri 'Pemeriksaan Ulang'
                DB::table('riwayat_revisi')->insert([
                    'id_pengajuan' => $penugasan->id_pengajuan,
                    'id_catatan' => null,
                    'id_dokumen_revisi' => null,
                    'id_pemeriksaan' => $pemeriksaanUlang->id_pemeriksaan,
                    'id_user' => $user->id_user,
                    'putaran_revisi' => $pemeriksaanUlang->putaran_ke,
                    'jenis_entri' => 'Pemeriksaan Ulang',
                    'ringkasan' => $catatanPemeriksaan ?: ($hasil === 'Sesuai' ? 'Seluruh dokumen dan bahan telah sesuai.' : 'Hasil pemeriksaan ulang belum sesuai.'),
                    'status_tahap' => ($hasil === 'Sesuai' ? 'Sesuai' : 'Belum Sesuai'),
                    'waktu_dicatat' => Carbon::now(),
                ]);

                // 4. Perlakuan bila Belum Sesuai ('Tidak Sesuai')
                if ($hasil === 'Tidak Sesuai') {
                    // Simpan ke catatan_perbaikan
                    $newCatatanId = DB::table('catatan_perbaikan')->insertGetId([
                        'id_pemeriksaan' => $pemeriksaanUlang->id_pemeriksaan,
                        'kategori_temuan' => 'Catatan Tambahan',
                        'detail_ketidaksesuaian' => $catatanPemeriksaan ?: 'Pemeriksaan ulang belum sesuai pada kelengkapan berkas revisi.',
                        'instruksi_perbaikan' => $catatanTambahan,
                        'tanggal_pencatatan' => Carbon::now(),
                        'batas_waktu_revisi' => Carbon::now()->addDays(7),
                        'status_tindak_lanjut' => 'Menunggu Perbaikan',
                    ]);

                    // Insert riwayat_revisi jenis_entri 'Catatan Tambahan'
                    DB::table('riwayat_revisi')->insert([
                        'id_pengajuan' => $penugasan->id_pengajuan,
                        'id_catatan' => $newCatatanId,
                        'id_dokumen_revisi' => null,
                        'id_pemeriksaan' => $pemeriksaanUlang->id_pemeriksaan,
                        'id_user' => $user->id_user,
                        'putaran_revisi' => $pemeriksaanUlang->putaran_ke,
                        'jenis_entri' => 'Catatan Tambahan',
                        'ringkasan' => $catatanTambahan,
                        'status_tahap' => 'Perbaikan diminta',
                        'waktu_dicatat' => Carbon::now(),
                    ]);

                    // Status pengajuan tetap 'Perlu Perbaikan'
                    DB::table('pengajuan')
                        ->where('id_pengajuan', $penugasan->id_pengajuan)
                        ->update([
                            'status_pengajuan' => 'Perlu Perbaikan',
                            'updated_at' => Carbon::now(),
                        ]);
                }
            });

            // 5. Notifikasi untuk Admin LPH di try-catch terpisah (Aturan #5)
            $warningNotif = null;
            try {
                $idAdmin = $penugasan->id_admin ?? DB::table('users')->where('role', 'Admin LPH')->value('id_user') ?? 1;
                $judulNotif = $hasil === 'Sesuai' ? 'Pemeriksaan ulang selesai' : 'Catatan perbaikan tambahan';
                $isiNotif = $hasil === 'Sesuai'
                    ? 'Pemeriksaan ulang untuk ' . $penugasan->nomor_pengajuan . ' telah selesai dengan hasil Sesuai.'
                    : 'Pemeriksaan ulang untuk ' . $penugasan->nomor_pengajuan . ': ' . $catatanTambahan;

                DB::table('notifikasi')->insert([
                    'id_penerima' => $idAdmin,
                    'id_pengajuan' => $penugasan->id_pengajuan,
                    'kategori' => $hasil === 'Sesuai' ? 'Perubahan Status Pemeriksaan' : 'Catatan Perbaikan',
                    'judul' => $judulNotif,
                    'isi' => $isiNotif,
                    'waktu_dibuat' => Carbon::now(),
                    'sudah_dibaca' => 0,
                    'status_pengiriman' => 'Terkirim',
                    'waktu_dikirim' => Carbon::now(),
                ]);
            } catch (\Throwable $notifEx) {
                $warningNotif = 'Pemeriksaan ulang berhasil disimpan, namun pembuatan notifikasi Admin LPH mengalami kendala.';
            }

            // 6. Redirect sesuai hasil (Aturan #4)
            if ($hasil === 'Sesuai') {
                return redirect()->route('auditor.laporan.create', $penugasan->id_penugasan)
                    ->with('success', 'Pemeriksaan selesai. Lanjutkan ke penyusunan laporan pemeriksaan.');
            } else {
                // Hasil Belum Sesuai
                $redirect = redirect()->route('auditor.ulang.show', $penugasan->id_penugasan)
                    ->with('catatan_saved', true)
                    ->with('success', 'Catatan tambahan tersimpan ke riwayat revisi. Status tetap Perlu Perbaikan. Menunggu dokumen revisi berikutnya.');

                if ($warningNotif) {
                    $redirect->with('warning_notif', $warningNotif);
                }

                return $redirect;
            }

        } catch (\Throwable $e) {
            // Tangkap error database dan tampilkan banner gagal dengan tombol "Coba Simpan Lagi" (Aturan #6)
            return redirect()->route('auditor.ulang.show', $penugasan->id_penugasan)
                ->withInput()
                ->with('save_failed', true)
                ->with('db_error', 'Hasil pemeriksaan ulang gagal disimpan: ' . $e->getMessage());
        }
    }
}
