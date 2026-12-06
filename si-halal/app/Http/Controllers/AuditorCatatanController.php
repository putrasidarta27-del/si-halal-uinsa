<?php

namespace App\Http\Controllers;

use App\Support\FindingDeduplicator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuditorCatatanController extends Controller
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

    public function index(Request $request)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);
        $search = trim($request->query('search', ''));

        $query = DB::table('penugasan')
            ->join('pengajuan', 'penugasan.id_pengajuan', '=', 'pengajuan.id_pengajuan')
            ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
            ->where('penugasan.id_auditor', $user->id_user)
            ->where('pengajuan.status_pengajuan', 'Perlu Perbaikan')
            ->select(
                'penugasan.id_penugasan',
                'penugasan.tanggal_penugasan',
                'pengajuan.id_pengajuan',
                'pengajuan.nomor_pengajuan',
                'pengajuan.status_pengajuan',
                'pelaku_usaha.nama_usaha',
                DB::raw('(SELECT nama_produk FROM produk WHERE produk.id_pengajuan = pengajuan.id_pengajuan ORDER BY id_produk LIMIT 1) as nama_produk')
            );

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('pengajuan.nomor_pengajuan', 'LIKE', '%' . $search . '%')
                    ->orWhere('pelaku_usaha.nama_usaha', 'LIKE', '%' . $search . '%')
                    ->orWhereExists(function ($subquery) use ($search) {
                        $subquery->select(DB::raw(1))
                            ->from('produk')
                            ->whereColumn('produk.id_pengajuan', 'pengajuan.id_pengajuan')
                            ->where('produk.nama_produk', 'LIKE', '%' . $search . '%');
                    });
            });
        }

        $penugasanList = $query
            ->orderBy('penugasan.tanggal_penugasan', 'desc')
            ->orderBy('penugasan.id_penugasan', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('auditor.catatan-index', [
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'penugasanList' => $penugasanList,
            'search' => $search,
        ]);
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

    protected function getCurrentPemeriksaan($idPenugasan)
    {
        $pemeriksaan = DB::table('pemeriksaan')
            ->where('id_penugasan', $idPenugasan)
            ->where('hasil_pemeriksaan', 'Tidak Sesuai')
            ->where(function ($query) {
                $query->where('status_pemeriksaan', 'Final')
                    ->orWhereNull('status_pemeriksaan');
            })
            ->orderBy('id_pemeriksaan', 'desc')
            ->first();

        return $pemeriksaan ?: DB::table('pemeriksaan')
            ->where('id_penugasan', $idPenugasan)
            ->where(function ($query) {
                $query->where('status_pemeriksaan', 'Final')
                    ->orWhereNull('status_pemeriksaan');
            })
            ->orderBy('id_pemeriksaan', 'desc')
            ->first();
    }

    /**
     * 1. Halaman Catatan Perbaikan (Auditor)
     */
    public function show($id)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        $penugasan = $this->getAuthorizedPenugasan($id, $user->id_user);

        if (!$penugasan) {
            return redirect()->route('auditor.penugasan')
                ->with('error', 'Penugasan tidak ditemukan atau Anda tidak memiliki akses ke pengajuan ini.');
        }

        $pemeriksaan = $this->getCurrentPemeriksaan($penugasan->id_penugasan);

        // Ambil daftar catatan_perbaikan untuk pemeriksaan ini
        $catatanList = collect();
        if ($pemeriksaan) {
            $catatanList = DB::table('catatan_perbaikan')
                ->where('id_pemeriksaan', $pemeriksaan->id_pemeriksaan)
                ->whereNull('deleted_at')
                ->orderBy('id_catatan', 'asc')
                ->get();
        }

        $catatanList = FindingDeduplicator::group($catatanList);

        // Ambil seluruh produk pengajuan untuk ringkasan yang akurat.
        $produkList = DB::table('produk')
            ->where('id_pengajuan', $penugasan->id_pengajuan)
            ->orderBy('id_produk')
            ->get();

        return view('auditor.catatan-perbaikan', [
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'penugasan' => $penugasan,
            'pemeriksaan' => $pemeriksaan,
            'catatanList' => $catatanList,
            'produkList' => $produkList,
            'urlDokumenRevisi' => route('auditor.revisi.show', $penugasan->id_penugasan),
        ]);
    }

    /**
     * 2. Simpan Catatan Perbaikan Baru
     */
    public function store(Request $request, $id)
    {
        $user = Auth::user();
        $penugasan = $this->getAuthorizedPenugasan($id, $user->id_user);

        if (!$penugasan) {
            return redirect()->route('auditor.penugasan')
                ->with('error', 'Akses ditolak atau penugasan tidak ditemukan.');
        }

        $pemeriksaan = $this->getCurrentPemeriksaan($penugasan->id_penugasan);

        if (!$pemeriksaan) {
            return redirect()->route('auditor.penugasan.show', $penugasan->id_penugasan)
                ->with('error', 'Pemeriksaan audit belum dilakukan untuk pengajuan ini.');
        }

        // Validasi input
        $kategori = trim($request->input('kategori_temuan', ''));
        $detail = trim($request->input('detail_ketidaksesuaian', ''));
        $instruksi = trim($request->input('instruksi_perbaikan', ''));

        if (empty($kategori) || empty($detail) || empty($instruksi)) {
            return redirect()->route('auditor.catatan.show', $penugasan->id_penugasan)
                ->withInput()
                ->with('db_error', 'Semua bidang bertanda bintang (*) wajib diisi.');
        }

        try {
            $duplicateExists = DB::transaction(function () use ($penugasan, $pemeriksaan, $user, $kategori, $detail, $instruksi) {
                DB::table('penugasan')
                    ->where('id_penugasan', $penugasan->id_penugasan)
                    ->lockForUpdate()
                    ->first();

                $signature = FindingDeduplicator::signature($kategori, $detail, $instruksi);
                $existingFindings = DB::table('catatan_perbaikan')
                    ->join('pemeriksaan as siklus_catatan', 'catatan_perbaikan.id_pemeriksaan', '=', 'siklus_catatan.id_pemeriksaan')
                    ->where('siklus_catatan.id_penugasan', $penugasan->id_penugasan)
                    ->where('catatan_perbaikan.status_tindak_lanjut', '!=', 'Sudah Sesuai')
                    ->whereNull('deleted_at')
                    ->select('catatan_perbaikan.*')
                    ->get();

                foreach ($existingFindings as $existingFinding) {
                    if (FindingDeduplicator::signature(
                        $existingFinding->kategori_temuan,
                        $existingFinding->detail_ketidaksesuaian,
                        $existingFinding->instruksi_perbaikan
                    ) === $signature) {
                        return true;
                    }
                }

                // 1. Insert catatan_perbaikan
                $idCatatan = DB::table('catatan_perbaikan')->insertGetId([
                    'id_pemeriksaan' => $pemeriksaan->id_pemeriksaan,
                    'kategori_temuan' => $kategori,
                    'detail_ketidaksesuaian' => $detail,
                    'instruksi_perbaikan' => $instruksi,
                    'tanggal_pencatatan' => Carbon::now(),
                    'batas_waktu_revisi' => Carbon::now()->addDays(7),
                    'status_tindak_lanjut' => 'Menunggu Perbaikan',
                ]);

                // 2. Insert riwayat_revisi (Append-only)
                DB::table('riwayat_revisi')->insert([
                    'id_pengajuan' => $penugasan->id_pengajuan,
                    'id_catatan' => $idCatatan,
                    'id_dokumen_revisi' => null,
                    'id_pemeriksaan' => $pemeriksaan->id_pemeriksaan,
                    'id_user' => $user->id_user,
                    'putaran_revisi' => $pemeriksaan->putaran_ke ?? 1,
                    'jenis_entri' => 'Catatan Perbaikan',
                    'ringkasan' => $instruksi,
                    'status_tahap' => 'Perbaikan diminta',
                    'waktu_dicatat' => Carbon::now(),
                ]);

                // 3. Pastikan status_pengajuan tetap 'Perlu Perbaikan'
                DB::table('pengajuan')
                    ->where('id_pengajuan', $penugasan->id_pengajuan)
                    ->update([
                        'status_pengajuan' => 'Perlu Perbaikan',
                        'updated_at' => Carbon::now(),
                    ]);
                return false;
            });

            if ($duplicateExists) {
                return redirect()->route('auditor.catatan.show', $penugasan->id_penugasan)
                    ->with('success', 'Temuan yang sama sudah tercatat; tidak dibuat duplikat.');
            }

            // 4. Blok try-catch terpisah untuk pembuatan notifikasi Admin LPH
            $warningNotif = null;
            try {
                $idAdmin = $penugasan->id_admin ?? DB::table('users')->where('peran', 'Admin LPH')->value('id_user') ?? 1;

                DB::table('notifikasi')->insert([
                    'id_penerima' => $idAdmin,
                    'id_pengajuan' => $penugasan->id_pengajuan,
                    'kategori' => 'Catatan Perbaikan',
                    'judul' => 'Catatan perbaikan baru',
                    'isi' => 'Lengkapi dokumen atau data untuk ' . $penugasan->nomor_pengajuan . ': ' . $detail,
                    'waktu_dibuat' => Carbon::now(),
                    'sudah_dibaca' => 0,
                    'status_pengiriman' => 'Terkirim',
                    'waktu_dikirim' => Carbon::now(),
                ]);
            } catch (\Throwable $notifEx) {
                $warningNotif = 'Catatan perbaikan berhasil disimpan, namun pengiriman notifikasi ke Admin LPH mengalami kendala.';
            }

            $redirect = redirect()->route('auditor.catatan.show', $penugasan->id_penugasan)
                ->with('success', 'Catatan perbaikan berhasil disimpan.');

            if ($warningNotif) {
                $redirect->with('warning_notif', $warningNotif);
            }

            return $redirect;
        } catch (\Throwable $e) {
            // Tangkap error database dan tampilkan banner gagal menyimpan
            return redirect()->route('auditor.catatan.show', $penugasan->id_penugasan)
                ->withInput()
                ->with('db_error', 'Catatan perbaikan gagal disimpan');
        }
    }

    public function update(Request $request, $id, $idCatatan)
    {
        $user = Auth::user();
        $penugasan = $this->getAuthorizedPenugasan($id, $user->id_user);

        if (!$penugasan) {
            return redirect()->route('auditor.penugasan')
                ->with('error', 'Akses ditolak atau penugasan tidak ditemukan.');
        }

        $pemeriksaan = $this->getCurrentPemeriksaan($penugasan->id_penugasan);
        $catatan = $pemeriksaan
            ? DB::table('catatan_perbaikan')
                ->where('id_catatan', $idCatatan)
                ->where('id_pemeriksaan', $pemeriksaan->id_pemeriksaan)
                ->whereNull('deleted_at')
                ->first()
            : null;

        if (!$catatan) {
            return redirect()->route('auditor.catatan.show', $penugasan->id_penugasan)
                ->with('error', 'Temuan tidak ditemukan atau sudah dihapus.');
        }

        $targetSignature = FindingDeduplicator::signature(
            $catatan->kategori_temuan,
            $catatan->detail_ketidaksesuaian,
            $catatan->instruksi_perbaikan
        );
        $relatedCatatanIds = DB::table('catatan_perbaikan')
            ->where('id_pemeriksaan', $pemeriksaan->id_pemeriksaan)
            ->whereNull('deleted_at')
            ->get()
            ->filter(function ($item) use ($targetSignature) {
                return FindingDeduplicator::signature(
                    $item->kategori_temuan,
                    $item->detail_ketidaksesuaian,
                    $item->instruksi_perbaikan
                ) === $targetSignature;
            })
            ->pluck('id_catatan')
            ->all();

        $categoryField = 'kategori_temuan_' . $idCatatan;
        $detailField = 'detail_ketidaksesuaian_' . $idCatatan;
        $instructionField = 'instruksi_perbaikan_' . $idCatatan;
        $input = $request->validate([
            $categoryField => 'required|string|max:100',
            $detailField => 'required|string|max:5000',
            $instructionField => 'required|string|max:5000',
        ]);
        $validated = [
            'kategori_temuan' => $input[$categoryField],
            'detail_ketidaksesuaian' => $input[$detailField],
            'instruksi_perbaikan' => $input[$instructionField],
        ];

        try {
            $duplicateExists = DB::transaction(function () use ($validated, $catatan, $relatedCatatanIds, $penugasan, $pemeriksaan, $user) {
                DB::table('penugasan')
                    ->where('id_penugasan', $penugasan->id_penugasan)
                    ->lockForUpdate()
                    ->first();

                $signature = FindingDeduplicator::signature(
                    $validated['kategori_temuan'],
                    $validated['detail_ketidaksesuaian'],
                    $validated['instruksi_perbaikan']
                );
                $existingFindings = DB::table('catatan_perbaikan')
                    ->join('pemeriksaan as siklus_catatan', 'catatan_perbaikan.id_pemeriksaan', '=', 'siklus_catatan.id_pemeriksaan')
                    ->where('siklus_catatan.id_penugasan', $penugasan->id_penugasan)
                    ->where('catatan_perbaikan.status_tindak_lanjut', '!=', 'Sudah Sesuai')
                    ->whereNotIn('catatan_perbaikan.id_catatan', $relatedCatatanIds)
                    ->whereNull('deleted_at')
                    ->select('catatan_perbaikan.*')
                    ->get();

                foreach ($existingFindings as $existingFinding) {
                    if (FindingDeduplicator::signature(
                        $existingFinding->kategori_temuan,
                        $existingFinding->detail_ketidaksesuaian,
                        $existingFinding->instruksi_perbaikan
                    ) === $signature) {
                        return true;
                    }
                }

                DB::table('catatan_perbaikan')
                    ->whereIn('id_catatan', $relatedCatatanIds)
                    ->update($validated);

                DB::table('riwayat_revisi')->insert([
                    'id_pengajuan' => $penugasan->id_pengajuan,
                    'id_catatan' => $catatan->id_catatan,
                    'id_dokumen_revisi' => null,
                    'id_pemeriksaan' => $pemeriksaan->id_pemeriksaan,
                    'id_user' => $user->id_user,
                    'putaran_revisi' => $pemeriksaan->putaran_ke ?? 1,
                    'jenis_entri' => 'Catatan Perbaikan',
                    'ringkasan' => 'Temuan diperbarui: ' . $validated['kategori_temuan'],
                    'status_tahap' => 'Temuan diperbarui',
                    'waktu_dicatat' => Carbon::now(),
                ]);
                return false;
            });

            if ($duplicateExists) {
                return redirect()->route('auditor.catatan.show', $penugasan->id_penugasan)
                    ->withInput()
                    ->with('error', 'Temuan tidak diperbarui karena isinya sama dengan temuan lain.');
            }
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('auditor.catatan.show', $penugasan->id_penugasan)
                ->withInput()
                ->with('error', 'Temuan gagal diperbarui. Silakan coba lagi.');
        }

        return redirect()->route('auditor.catatan.show', $penugasan->id_penugasan)
            ->with('success', 'Temuan berhasil diperbarui.');
    }

    public function destroy($id, $idCatatan)
    {
        $user = Auth::user();
        $penugasan = $this->getAuthorizedPenugasan($id, $user->id_user);

        if (!$penugasan) {
            return redirect()->route('auditor.penugasan')
                ->with('error', 'Akses ditolak atau penugasan tidak ditemukan.');
        }

        $pemeriksaan = $this->getCurrentPemeriksaan($penugasan->id_penugasan);
        $catatan = $pemeriksaan
            ? DB::table('catatan_perbaikan')
                ->where('id_catatan', $idCatatan)
                ->where('id_pemeriksaan', $pemeriksaan->id_pemeriksaan)
                ->whereNull('deleted_at')
                ->first()
            : null;

        if (!$catatan) {
            return redirect()->route('auditor.catatan.show', $penugasan->id_penugasan)
                ->with('error', 'Temuan tidak ditemukan atau sudah dihapus.');
        }

        $targetSignature = FindingDeduplicator::signature(
            $catatan->kategori_temuan,
            $catatan->detail_ketidaksesuaian,
            $catatan->instruksi_perbaikan
        );
        $relatedCatatanIds = DB::table('catatan_perbaikan')
            ->where('id_pemeriksaan', $pemeriksaan->id_pemeriksaan)
            ->whereNull('deleted_at')
            ->get()
            ->filter(function ($item) use ($targetSignature) {
                return FindingDeduplicator::signature(
                    $item->kategori_temuan,
                    $item->detail_ketidaksesuaian,
                    $item->instruksi_perbaikan
                ) === $targetSignature;
            })
            ->pluck('id_catatan')
            ->all();

        try {
            DB::transaction(function () use ($catatan, $relatedCatatanIds, $penugasan, $pemeriksaan, $user) {
                DB::table('catatan_perbaikan')
                    ->whereIn('id_catatan', $relatedCatatanIds)
                    ->update(['deleted_at' => Carbon::now()]);

                DB::table('riwayat_revisi')->insert([
                    'id_pengajuan' => $penugasan->id_pengajuan,
                    'id_catatan' => $catatan->id_catatan,
                    'id_dokumen_revisi' => null,
                    'id_pemeriksaan' => $pemeriksaan->id_pemeriksaan,
                    'id_user' => $user->id_user,
                    'putaran_revisi' => $pemeriksaan->putaran_ke ?? 1,
                    'jenis_entri' => 'Catatan Perbaikan',
                    'ringkasan' => 'Temuan dihapus: ' . $catatan->kategori_temuan . ' — ' . $catatan->detail_ketidaksesuaian,
                    'status_tahap' => 'Temuan dihapus',
                    'waktu_dicatat' => Carbon::now(),
                ]);
            });
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('auditor.catatan.show', $penugasan->id_penugasan)
                ->with('error', 'Temuan gagal dihapus. Riwayat dan berkas tidak diubah.');
        }

        return redirect()->route('auditor.catatan.show', $penugasan->id_penugasan)
            ->with('success', 'Temuan dihapus dari daftar aktif. Riwayat dan dokumen terkait tetap tersimpan.');
    }
}
