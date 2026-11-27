<?php

namespace App\Http\Controllers;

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
            ->where(function ($q) use ($id) {
                $q->where('penugasan.id_penugasan', $id)
                  ->orWhere('pengajuan.id_pengajuan', $id)
                  ->orWhere('pengajuan.nomor_pengajuan', $id);
            })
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

        // Ambil pemeriksaan Final terakhir yang berstatus 'Tidak Sesuai'
        $pemeriksaan = DB::table('pemeriksaan')
            ->where('id_penugasan', $penugasan->id_penugasan)
            ->where('hasil_pemeriksaan', 'Tidak Sesuai')
            ->orderBy('id_pemeriksaan', 'desc')
            ->first();

        if (!$pemeriksaan) {
            $pemeriksaan = DB::table('pemeriksaan')
                ->where('id_penugasan', $penugasan->id_penugasan)
                ->orderBy('id_pemeriksaan', 'desc')
                ->first();
        }

        // Ambil daftar catatan_perbaikan untuk pemeriksaan ini
        $catatanList = collect();
        if ($pemeriksaan) {
            $catatanList = DB::table('catatan_perbaikan')
                ->where('id_pemeriksaan', $pemeriksaan->id_pemeriksaan)
                ->orderBy('id_catatan', 'asc')
                ->get();
        }

        if ($catatanList->isEmpty()) {
            // Cek apakah ada catatan perbaikan untuk penugasan ini di pemeriksaan lain
            $catatanList = DB::table('catatan_perbaikan')
                ->join('pemeriksaan', 'catatan_perbaikan.id_pemeriksaan', '=', 'pemeriksaan.id_pemeriksaan')
                ->where('pemeriksaan.id_penugasan', $penugasan->id_penugasan)
                ->select('catatan_perbaikan.*')
                ->orderBy('catatan_perbaikan.id_catatan', 'asc')
                ->get();
        }

        // Ambil data produk pengajuan untuk ringkasan di atas
        $firstProduk = DB::table('produk')
            ->where('id_pengajuan', $penugasan->id_pengajuan)
            ->first();

        return view('auditor.catatan-perbaikan', [
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'penugasan' => $penugasan,
            'pemeriksaan' => $pemeriksaan,
            'catatanList' => $catatanList,
            'firstProduk' => $firstProduk,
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

        $pemeriksaan = DB::table('pemeriksaan')
            ->where('id_penugasan', $penugasan->id_penugasan)
            ->where('hasil_pemeriksaan', 'Tidak Sesuai')
            ->orderBy('id_pemeriksaan', 'desc')
            ->first();

        if (!$pemeriksaan) {
            $pemeriksaan = DB::table('pemeriksaan')
                ->where('id_penugasan', $penugasan->id_penugasan)
                ->orderBy('id_pemeriksaan', 'desc')
                ->first();
        }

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
            // Transaksi database: Simpan catatan_perbaikan, riwayat_revisi, dan pastikan status pengajuan
            DB::transaction(function () use ($penugasan, $pemeriksaan, $user, $kategori, $detail, $instruksi) {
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
            });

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
}
